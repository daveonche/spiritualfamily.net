# Core › Automation › Tags › Manage Tags

Source: coollabsio/coolify-docs `content/docs/core/automation/tags/manage-tags.mdx` @ main `4445fa9a`.

## Create a tag

- Open **Tags** in the main sidebar > **New tag** > enter a unique name of 2–255 characters without spaces > **Create tag**; Coolify stores the name in lowercase. The new tag can remain empty until resources are assigned.

## Assign from a resource

- Manage tags from the application or service that should belong to the group.
- Coolify creates a new team tag when the name does not exist and reuses an existing tag when it does.
- Open the resource > **Tags** > enter a name in **Create new or assign existing tags** > click **Add**; new and reused tags appear under **Assigned Tags**.
- Multiple names at once: separate with spaces, e.g. `production storefront eu` — not commas.
- Each name must contain at least two characters; Coolify removes HTML and stores names in lowercase.

## Assign an existing tag

- Team tags not assigned to the resource appear under **Existing Tags**; click a name to assign it without re-entering.
- The same tag can be assigned to applications and services in different projects or environments within the team.

## Connect resources from a tag

- Open the tag > **Connect to resources** — resources are grouped by project and environment; select a resource to assign the tag, clear its selection to remove the assignment. Each change saves immediately and needs permission to update the resource.
- On a wide screen, **Connect in canvas** opens a visual view of the assignments. Tags connect to applications, services, and standalone databases; bulk deployment by tag operates on applications and services.

## Remove

- Under **Assigned Tags**, click the remove icon beside the tag name — removed from this resource immediately.
- Removing a tag does not stop, restart, or redeploy the resource.

## Delete a tag

- Removing the last assignment leaves the tag available for reuse — Coolify no longer removes it automatically.
- To remove the tag itself: open **Tags** > select the tag > **Delete** > review the confirmation > enter the tag name and confirm. Deleting removes its assignments from every resource; the resources keep running. Only team Owners and Admins can delete team tags.

## Troubleshoot

- Invalid tag → use a name with at least two characters; separate multiple names with spaces, not commas.
- Duplicate tag → the resource already has that tag; check **Assigned Tags** instead of adding it again.
- Tag controls are unavailable → permission to update the resource is required; ask a team administrator to update the role or make the change.
