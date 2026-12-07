# Framework Documentation Templates

Load this reference when scaffolding the documentation tree, formatting
status output, or generating a PlantUML diagram.

## Target Directory Architecture

This skill owns `developer-guide/`. The framework reference root also holds
the upgrade guidance siblings it coordinates with (distilled by the upgrade
workflow, not this one):

```text
.agent/specs/references/<FRAMEWORK>/
├── upgrading.md                   # version independent upgrade rules; load before
│                                  #   any work crossing a version boundary
├── upgrade-notes/                 # per version transition deltas that DRIVE the
│   ├── <from>-to-<to>.md          #   topic updates; one file per documented
│   └── <from>-to-<to>/            #   transition, named after official page slugs;
│                                  #   large transitions split into detail files
└── developer-guide/               # this skill's output
    ├── index.md                   # topic map: file, source page, scope, status
    ├── source-listing-<ref>.json  # baseline contents listing (per file sha/size)
    ├── <topic>.md                 # one distilled file per source page
    └── <topic>/                   # only for large source pages
        └── <category>.md          # split files, one per logical category
```

## Status Output Template

When `#framework-docs-status` is entered, respond with:

```text
Framework Documentation Progress:
✓ Completed: [completed steps]
⧖ Current: [current task]
☐ Next: [next tasks]

Use #generate-framework-docs, #update-framework-docs, or #generate-plantuml-diagram to continue
```

## PlantUML Diagram Template

Replace `[Component definitions]` and `[Relationship definitions]` with the
actual diagram content:

```plantuml
@startuml
' Theme selection
!theme plain

' Component definitions
[Component definitions]

' Relationship definitions
[Relationship definitions]

@enduml
```
