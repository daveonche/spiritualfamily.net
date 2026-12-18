#!/usr/bin/env bash
# Activate the required bundled and manual Elgg plugins in list order,
# reporting already-active plugins separately from newly activated
# ones, then
# deactivate the bundled front page plugin and confirm the core
# notifications service is available and enabled. The final report
# counts changes so consecutive runs can be compared.

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
readonly SCRIPT_DIR
readonly PLUGIN_LIST="${SCRIPT_DIR}/required_plugins.txt"
readonly ELGG_CLI="${ELGG_CLI:-${SCRIPT_DIR}/../vendor/bin/elgg-cli}"
readonly ELGG_MOD_DIR="${SCRIPT_DIR}/../vendor/elgg/elgg/mod"
readonly PROJECT_MOD_DIR="${SCRIPT_DIR}/../mod"
readonly -a DEACTIVATE_PLUGINS=(custom_index)

VERBOSE=0
DEBUG=0

# Print usage information with examples.
# Arguments: none
# Outputs: usage text to STDOUT
# Returns: 0
usage() {
  cat <<'EOF'
Usage: provision_plugins.sh [-v|--verbose] [-d|--debug] [-h|--help]

Activate the required bundled and manual Elgg plugins in list order,
report the result, deactivate the bundled front page plugin, and
confirm the core notifications service is available and enabled. Run
inside the app
container as the web server user:

  docker compose -f compose.yml -f compose.dev.yml exec -T --user www-data:www-data app bash /var/www/html/bin/provision_plugins.sh

Options:
  -v, --verbose  Print detailed progress information
  -d, --debug    Enable shell tracing (set -x)
  -h, --help     Show this help and exit

Examples:
  provision_plugins.sh
  provision_plugins.sh --verbose
  provision_plugins.sh --debug
EOF
}

# Print a message only when verbose mode is enabled.
# Globals: VERBOSE
# Arguments: message text
# Outputs: message to STDERR when VERBOSE is 1
# Returns: 0
log_verbose() {
  if (( VERBOSE )); then
    printf '%s\n' "$*" >&2
  fi
}

# Strip leading and trailing whitespace from a string.
# Arguments: string
# Outputs: trimmed string to STDOUT
# Returns: 0
trim() {
  local value="${1}"
  value="${value#"${value%%[![:space:]]*}"}"
  value="${value%"${value##*[![:space:]]}"}"
  printf '%s' "${value}"
}

# Read plugin identifiers from the list file, skipping blank lines and
# comments. Prints one identifier per line to STDOUT.
# Globals: PLUGIN_LIST
# Arguments: none
# Outputs: plugin identifiers, one per line
# Returns: 0 on success, 1 when the list file is missing or empty
read_plugin_list() {
  local line
  local count=0

  if [[ ! -f "${PLUGIN_LIST}" ]]; then
    printf 'ERROR: plugin list not found: %s\n' "${PLUGIN_LIST}" >&2
    return 1
  fi

  while IFS= read -r line || [[ -n "${line}" ]]; do
    line="${line%%#*}"
    line="$(trim "${line}")"
    if [[ -z "${line}" ]]; then
      continue
    fi
    printf '%s\n' "${line}"
    count=$(( count + 1 ))
  done < "${PLUGIN_LIST}"

  if (( count == 0 )); then
    printf 'ERROR: plugin list is empty: %s\n' "${PLUGIN_LIST}" >&2
    return 1
  fi

  log_verbose "Read ${count} plugin identifiers from ${PLUGIN_LIST}"
}

# List the IDs of currently active plugins, one per line.
# Globals: ELGG_CLI
# Arguments: none
# Outputs: active plugin IDs to STDOUT; errors to STDERR
# Returns: 0 on success, 1 when the CLI call fails
list_active_plugins() {
  local output

  if ! output="$("${ELGG_CLI}" plugins:list --status active)"; then
    printf 'ERROR: failed to list active plugins\n' >&2
    return 1
  fi

  printf '%s\n' "${output}" | awk -F'|' '
    NR > 2 && /^[|]/ {
      id = $3
      sub(/^[[:space:]]+/, "", id)
      sub(/[[:space:]]+$/, "", id)
      if (id != "") {
        print id
      }
    }
  '
}

# Activate a single plugin through the Elgg CLI.
# Globals: ELGG_CLI
# Arguments: plugin ID
# Outputs: CLI progress to STDERR; errors to STDERR
# Returns: 0 on success, 1 when activation fails
activate_plugin() {
  local id="${1}"

  if ! "${ELGG_CLI}" plugins:activate "${id}" >&2; then
    printf 'ERROR: failed to activate plugin: %s\n' "${id}" >&2
    return 1
  fi
}

# Deactivate a single plugin through the Elgg CLI.
# Globals: ELGG_CLI
# Arguments: plugin ID
# Outputs: CLI progress to STDERR; errors to STDERR
# Returns: 0 on success, 1 when deactivation fails
deactivate_plugin() {
  local id="${1}"

  if ! "${ELGG_CLI}" plugins:deactivate "${id}" >&2; then
    printf 'ERROR: failed to deactivate plugin: %s\n' "${id}" >&2
    return 1
  fi
}

# Check whether a plugin ID appears in a newline-separated list.
# Arguments: plugin ID, newline-separated list
# Returns: 0 when present, 1 when absent
list_contains() {
  local needle="${1}"
  local haystack="${2}"
  local item
  while IFS= read -r item; do
    if [[ "${item}" == "${needle}" ]]; then
      return 0
    fi
  done <<< "${haystack}"
  return 1
}

# Verify the core notifications service is available and enabled by
# booting the Elgg application and checking the service instance and
# its registered delivery methods.
# Globals: SCRIPT_DIR
# Arguments: none
# Outputs: result line to STDOUT; failure reason to STDERR
# Returns: 0 when the service is available and enabled, 1 otherwise
check_notifications_service() {
  local output

  if ! output="$(cd "${SCRIPT_DIR}/.." && php <<'PHP' 2>&1
<?php
require_once 'vendor/autoload.php';

$app = \Elgg\Application::getInstance();
$app->start();

$service = $app->internal_services->notifications;
if (!($service instanceof \Elgg\Notifications\NotificationsService)) {
    fwrite(STDERR, "notifications service is not available\n");
    exit(1);
}

$methods = elgg_get_notification_methods();
if (empty($methods)) {
    fwrite(STDERR, "no notification delivery methods are registered\n");
    exit(1);
}

printf("delivery methods: %s\n", implode(', ', $methods));
PHP
)"; then
    printf 'notifications: FAIL: %s\n' "${output}" >&2
    return 1
  fi

  printf 'notifications: PASS\n'
  log_verbose "${output}"
}

# Parse options, verify the plugin set, activate missing plugins,
# deactivate the front page plugin, and report the result.
# Globals: VERBOSE, DEBUG, ELGG_MOD_DIR, PROJECT_MOD_DIR,
#   DEACTIVATE_PLUGINS
# Arguments: command-line options
# Outputs: report to STDOUT; errors to STDERR
# Returns: 0 on success, 1 on failure
main() {
  while [[ $# -gt 0 ]]; do
    case "$1" in
      -v|--verbose) VERBOSE=1 ;;
      -d|--debug) DEBUG=1 ;;
      -h|--help)
        usage
        return 0
        ;;
      *)
        printf 'ERROR: unknown option: %s\n' "$1" >&2
        usage >&2
        return 1
        ;;
    esac
    shift
  done

  if (( DEBUG )); then
    set -x
  fi

  local list
  if ! list="$(read_plugin_list)"; then
    return 1
  fi

  local -a plugins=()
  local id
  while IFS= read -r id; do
    plugins+=("${id}")
  done <<< "${list}"

  local missing=0
  for id in "${plugins[@]}"; do
    if [[ ! -f "${ELGG_MOD_DIR}/${id}/elgg-plugin.php" ]] \
      && [[ ! -f "${PROJECT_MOD_DIR}/${id}/elgg-plugin.php" ]]; then
      printf 'ERROR: required plugin not present: %s\n' "${id}" >&2
      missing=1
    fi
  done

  if (( missing )); then
    printf 'ERROR: aborting; required plugins are missing\n' >&2
    return 1
  fi

  log_verbose "Verified ${#plugins[@]} required plugins are present"

  local active_list
  if ! active_list="$(list_active_plugins)"; then
    return 1
  fi

  local -a activated=()
  local -a already=()
  for id in "${plugins[@]}"; do
    if list_contains "${id}" "${active_list}"; then
      already+=("${id}")
      printf 'already active: %s\n' "${id}"
      continue
    fi

    log_verbose "Activating plugin: ${id}"
    if ! activate_plugin "${id}"; then
      return 1
    fi
    activated+=("${id}")
    printf 'activated: %s\n' "${id}"
  done

  local final_list
  if ! final_list="$(list_active_plugins)"; then
    return 1
  fi

  local failed=0
  for id in "${plugins[@]}"; do
    if ! list_contains "${id}" "${final_list}"; then
      printf 'ERROR: plugin is not active after provisioning: %s\n' "${id}" >&2
      failed=1
    fi
  done

  if (( failed )); then
    return 1
  fi

  local -a deactivated=()
  local -a inactive=()
  for id in "${DEACTIVATE_PLUGINS[@]}"; do
    if ! list_contains "${id}" "${final_list}"; then
      inactive+=("${id}")
      printf 'already inactive: %s\n' "${id}"
      continue
    fi

    log_verbose "Deactivating plugin: ${id}"
    if ! deactivate_plugin "${id}"; then
      return 1
    fi
    deactivated+=("${id}")
    printf 'deactivated: %s\n' "${id}"
  done

  local post_list
  if ! post_list="$(list_active_plugins)"; then
    return 1
  fi

  local still_active=0
  for id in "${DEACTIVATE_PLUGINS[@]}"; do
    if list_contains "${id}" "${post_list}"; then
      printf 'ERROR: plugin is still active after deactivation: %s\n' "${id}" >&2
      still_active=1
    fi
  done

  if (( still_active )); then
    return 1
  fi

  if ! check_notifications_service; then
    return 1
  fi

  local changes
  changes=$(( ${#activated[@]} + ${#deactivated[@]} ))

  printf '\nSummary: %d already active, %d newly activated, %d total\n' \
    "${#already[@]}" "${#activated[@]}" "${#plugins[@]}"
  printf 'Deactivations: %d deactivated, %d already inactive\n' \
    "${#deactivated[@]}" "${#inactive[@]}"
  printf 'changes: %d\n' "${changes}"
  if (( changes == 0 )); then
    printf 'result: no changes\n'
  else
    printf 'result: changes applied\n'
  fi
}

if [[ "${BASH_SOURCE[0]}" == "${0}" ]]; then
  main "$@"
fi
