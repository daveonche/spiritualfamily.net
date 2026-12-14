#!/usr/bin/env bash
# Read the required bundled Elgg plugin list and report its contents.
# The list file is the single source of plugin identifiers.

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
readonly SCRIPT_DIR
readonly PLUGIN_LIST="${SCRIPT_DIR}/required_plugins.txt"

VERBOSE=0
DEBUG=0

# Print usage information with examples.
# Arguments: none
# Outputs: usage text to STDOUT
# Returns: 0
usage() {
  cat <<'EOF'
Usage: provision_plugins.sh [-v|--verbose] [-d|--debug] [-h|--help]

Read the required bundled Elgg plugin list and report its contents.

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
    line="${line#"${line%%[![:space:]]*}"}"
    line="${line%"${line##*[![:space:]]}"}"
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

# Parse options, read the plugin list, and report it.
# Globals: VERBOSE, DEBUG
# Arguments: command-line options
# Outputs: plugin identifiers to STDOUT; errors to STDERR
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

  read_plugin_list
}

if [[ "${BASH_SOURCE[0]}" == "${0}" ]]; then
  main "$@"
fi
