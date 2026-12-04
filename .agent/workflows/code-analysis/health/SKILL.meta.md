# Codebase Health Check Prompt

## AI Assistant Compatibility

- LLM: Gemini 4 Neon
- Tested With: Aider

## SDLC Phase

Analysis and review: pre-update code review, quality assessment, and technical debt identification.

## Complexity Rating

Medium. A staged, interactive review with a manual per-file check.

## Usage Guidelines

- Load `SKILL.md` before starting.
- Stay in `/ask` mode during the analysis, switching to `/code` only to run the approved health tools and save the report.
- Add only the source files under review, not the whole repository.
- Answer each `[STOP]` gate before moving on.

## Prompt Characteristics

- Staged prompt with `[STOP]` gates at each step.
- Read-only analysis: it reports findings and does not edit files.
- Findings are grouped into six categories and four severity levels.

## Best Practices

- Review in path batches when the project is large.
- Save the final report to a file for the record.
- Treat the report as a review aid, not a substitute for the project's own tests and linters.

## Potential Challenges

- The manual per-file review can miss issues in large projects.
- Tool output is not produced automatically, so coverage depends on what is in context.

## Recommended Mitigation Strategies

- Split large projects into smaller path batches.
- Pair this review with the project's own test and lint runs.

## Version

- Current Version: 1.1.5
- Last Updated: 2026-12-03
- Stability: Experimental

## Description

Comprehensive source code analysis tool that identifies critical issues across multiple dimensions of code quality.

## Purpose

This prompt guides the user through analyzing the codebase for quality, security, and performance issues, providing a categorized report of findings.

## Usage

Use this prompt when you need to perform a health check on your source code, identify technical debt, or prepare for a code review.

### Commands

- `$code-analysis-health`: Starts or resumes the codebase health analysis workflow.
- `#analyze-health`: Internal shorthand for the same workflow.

### Workflow

For the full step-by-step workflow, see `SKILL.md`.

The analysis proceeds through these high-level stages:

1. **Mode & Context Verification**: Ensure `/ask` mode and relevant source files are loaded.
2. **File Collection**: Scan and build a list of source files to analyze.
3. **Per File Analysis**: Run approved project health tools, then analyze each file for logic, performance, security, error handling, import statements, and structure, followed by project dependency analysis. Confirm every approved file was reviewed (recording findings or a clean status).
4. **Issue Categorization**: Organize findings into logic, performance, security, error handling, dependencies, and structure categories. Keep these categories high-level unless the user asks for additional detail.
5. **Interactive Issue Review**: Present categorized findings with issue counts and allow the user to dive deeper, generate the full health report, or focus on critical issues only. Generating the full health report is the default when no selection is made.
6. **Generate Report**: Output the final health analysis report, using severity classification and a `Critical Issues Summary`, and provide instructions to save it.

## Best suited for

- Pre-update code review
- Quality assessment
- Technical debt identification
- Security audit
- Performance optimization
- Maintenance planning
