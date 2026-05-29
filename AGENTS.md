# AGENTS.md instructions for /Users/taamlee/Local Sites/motorbiketourexpert/app/public/wp-content/themes/flatsome-child

## CodeGraph

This project has a CodeGraph MCP server (`codegraph_*` tools) configured. CodeGraph is a tree-sitter-parsed knowledge graph of every symbol, edge, and file. Reads are sub-millisecond and return structural information grep cannot.

Use CodeGraph for structural questions such as definitions, callers, callees, impact analysis, signatures, task context, and file structure. Use native search only for literal strings, comments, config, docs, or after a specific file is already known.

If `.codegraph/` does not exist, ask before initializing:

> I notice this project doesn't have CodeGraph initialized. Want me to run `codegraph init -i` to build the index?

## LSP MCP

Codex has `lsp-mcp-server` configured globally. It bridges Language Server Protocol servers into MCP tools.

Installed language servers:

- TypeScript/JavaScript: `typescript-language-server --stdio`
- PHP: `intelephense --stdio`

Use LSP tools for semantic navigation when available:

- Find definitions: `lsp_goto_definition`
- Find references: `lsp_find_references`
- Search symbols: `lsp_workspace_symbols` or `lsp_find_symbol`
- File outline: `lsp_document_symbols`
- Type/docs: `lsp_hover`
- Diagnostics: `lsp_diagnostics`

Text search tools are still appropriate for literal strings, docs, config files, and non-code searches.

## Playwright Permission

Do not open, launch, navigate, or run Playwright automatically.

Before using any Playwright/browser automation tool, ask the user for permission first and wait for approval. This includes opening a local site, taking screenshots, checking UI state, navigating pages, clicking controls, or running Playwright scripts.
