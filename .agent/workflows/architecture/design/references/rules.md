# Architecture Design Consolidated Rules

1. Focus on core scaffolding decisions that are hard to change later.
2. Never assume a specific application type (UI/CLI/Service); confirm with the user first.
3. Always compare at least two structurally distinct shapes before selecting one (design-twice).
4. Screen the selected shape against all eight architecture red flags before closing `[STEP 3]`.
5. Document realistic failure modes, data flow edge paths (nil, empty, error), concrete security boundaries, and rollback posture.
6. Explicitly list what is **NOT in scope** in the architecture document.
7. Complete all planning before implementation and generate all files in `/code` mode only.
8. Never embed Mermaid diagram source in documentation markdown; always render and link PNG images using `mmdc -p /home/puppeteer-config.json`.
9. Wait for explicit mode changes and never skip `[STOP]` points.
10. Loop for feedback until explicit `proceed` is received at each planning step.
11. Inspect before asking: read existing repository code and docs and cite findings before asking the user; only product and preference calls reach the user.
12. Storage follows the data's queries, integrity rules, and update boundaries, not file count; fields queried, constrained, or updated on their own get explicit columns or tables, and JSON suits a document read and written whole.
13. Every constraint, layer, or abstraction names the concrete harm it prevents; no speculative structure.
14. Prefer the shape that covers the whole requirement (error paths, observability, tests) over the 90 percent shortcut; at equal coverage, choose the smaller shape.
15. Each error path names its class, trigger, handler, and user visible result; zero silent failures.
16. Logs, metrics, and alerts are launch scope core components, not later additions.
17. Every opinionated default documents its escape hatch.
18. Name concrete components, protocols, and boundaries; what the doc does not specify will not exist at implementation.
19. The architecture document leaves no design decisions for the implementer and quantifies with exact counts, metrics, and targets.
20. State one falsifiable, observable check that the architecture holds.
21. Prefer the shape that reaches the 12 month ideal without a rewrite.
22. Flag irreversible choices (data model, API contracts, state ownership) as one way doors and confirm them explicitly; never auto decide them.
