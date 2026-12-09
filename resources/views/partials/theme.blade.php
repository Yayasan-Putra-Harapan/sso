{{-- Shared design tokens & UI primitives. Include inside <head>. --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');

    :root {
        --ink: #0c3b37;
        --ink-soft: #14514c;
        --brand: #0f766e;
        --brand-strong: #0b5d57;
        --brand-tint: #e7f2f0;
        --accent: #e07a4b;
        --accent-ink: #a94e26;
        --accent-tint: #fbeee7;
        --paper: #f6f4ef;
        --card: #ffffff;
        --line: #e6e0d6;
        --line-strong: #d8d0c3;
        --text: #16241f;
        --muted: #5f6f6b;
        --ok: #1a7f4b;
        --ok-tint: #e8f6ee;
        --danger: #b42318;
        --danger-tint: #fdecea;
        --warn: #a06a10;
        --warn-tint: #fdf5e3;

        --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        --font-mono: 'JetBrains Mono', ui-monospace, 'Cascadia Code', Consolas, monospace;

        --radius-sm: 9px;
        --radius: 13px;
        --radius-lg: 18px;
        --shadow-sm: 0 1px 2px rgba(16, 40, 36, .05);
        --shadow: 0 1px 2px rgba(16, 40, 36, .04), 0 12px 28px -18px rgba(16, 40, 36, .35);
        --shadow-lg: 0 24px 60px -32px rgba(16, 40, 36, .45);
        --ring: 0 0 0 3px rgba(15, 118, 110, .22);
        --ease: cubic-bezier(.2, .7, .2, 1);
    }

    *, *::before, *::after { box-sizing: border-box; }

    .eyebrow {
        font-family: var(--font-mono);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--accent-ink);
    }

    a { color: var(--brand); text-underline-offset: 2px; }

    :where(a, button, input, textarea, select, summary, [tabindex]):focus-visible {
        outline: none;
        box-shadow: var(--ring);
        border-radius: var(--radius-sm);
    }

    .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        min-height: 42px;
        padding: 9px 16px;
        font-family: var(--font-sans);
        font-size: 13.5px; font-weight: 600;
        line-height: 1;
        border: 1px solid var(--line-strong);
        border-radius: var(--radius-sm);
        background: var(--card);
        color: var(--text);
        cursor: pointer;
        text-decoration: none;
        transition: background .16s var(--ease), border-color .16s var(--ease), transform .12s var(--ease), box-shadow .16s var(--ease);
    }
    .btn:hover { border-color: #c9c1b2; background: #faf8f4; }
    .btn:active { transform: translateY(1px); }
    .btn svg { width: 16px; height: 16px; flex: 0 0 auto; }

    .btn-primary { background: var(--brand); border-color: var(--brand); color: #fff; }
    .btn-primary:hover { background: var(--brand-strong); border-color: var(--brand-strong); }

    .btn-danger { color: var(--danger); border-color: #f0c9c4; background: #fff; }
    .btn-danger:hover { background: var(--danger-tint); border-color: #e6b2ab; }

    .btn-ghost { background: transparent; border-color: transparent; color: var(--muted); }
    .btn-ghost:hover { background: rgba(12, 59, 55, .06); color: var(--ink); }

    .btn-sm { min-height: 34px; padding: 6px 11px; font-size: 12.5px; }
    .btn-block { width: 100%; }
    .btn[disabled], .btn[aria-disabled="true"] { opacity: .55; pointer-events: none; }

    .field { margin-bottom: 16px; }
    .label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text); }
    .input, .select, .textarea {
        width: 100%;
        padding: 10px 13px;
        font-family: var(--font-sans);
        font-size: 14px;
        color: var(--text);
        background: #fff;
        border: 1px solid var(--line-strong);
        border-radius: var(--radius-sm);
        transition: border-color .16s var(--ease), box-shadow .16s var(--ease);
    }
    .input::placeholder, .textarea::placeholder { color: #9aa6a1; }
    .input:hover, .textarea:hover, .select:hover { border-color: #c9c1b2; }
    .input:focus, .textarea:focus, .select:focus { border-color: var(--brand); box-shadow: var(--ring); outline: none; }
    .textarea { min-height: 84px; resize: vertical; }
    .input[type="file"] { padding: 7px 10px; cursor: pointer; color: var(--muted); }
    .input[type="file"]::file-selector-button {
        font-family: var(--font-sans); font-size: 12.5px; font-weight: 600;
        margin-right: 12px; padding: 7px 12px; border-radius: 7px;
        border: 1px solid var(--line-strong); background: #faf8f4; color: var(--text); cursor: pointer;
    }
    .input[type="file"]::file-selector-button:hover { background: #f2eee7; }
    .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
    .field-error { font-size: 12.5px; color: var(--danger); margin-top: 6px; }

    .card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
    }

    .badge {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 11.5px; font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--brand-tint); color: var(--brand-strong);
        border: 1px solid #cfe6e1;
    }
    .badge-accent { background: var(--accent-tint); color: #b85a2c; border-color: #f4d7c7; }
    .badge-muted { background: #eef0ec; color: var(--muted); border-color: var(--line); }

    .pill { font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px; white-space: nowrap; }
    .pill-on { background: var(--ok-tint); color: var(--ok); }
    .pill-off { background: var(--danger-tint); color: var(--danger); }

    .alert { border-radius: var(--radius-sm); padding: 12px 15px; font-size: 13.5px; line-height: 1.55; border: 1px solid transparent; }
    .alert-ok { background: var(--ok-tint); color: #14663c; border-color: #bfe6d0; }
    .alert-err { background: var(--danger-tint); color: var(--danger); border-color: #f3c6c0; }
    .alert-info { background: #eef4f8; color: #245268; border-color: #cfe1ec; }
    .alert-warn { background: var(--warn-tint); color: var(--warn); border-color: #f0dca8; }

    code.mono, .mono { font-family: var(--font-mono); font-size: .92em; }
    code.chip { font-family: var(--font-mono); font-size: 12px; background: #eef1ee; color: #26403a; padding: 2px 7px; border-radius: 6px; }

    .table-wrap { overflow-x: auto; border-radius: var(--radius); border: 1px solid var(--line); background: var(--card); }
    .table { width: 100%; border-collapse: collapse; }
    .table th {
        text-align: left; padding: 12px 16px;
        font-size: 11px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase;
        color: var(--muted); background: #faf8f4; border-bottom: 1px solid var(--line);
    }
    .table td { padding: 13px 16px; font-size: 13.5px; border-bottom: 1px solid var(--line); vertical-align: middle; }
    .table tbody tr:last-child td { border-bottom: 0; }
    .table tbody tr { transition: background .14s var(--ease); }
    .table tbody tr:hover { background: #fafaf7; }

    .skip-link {
        position: absolute; left: 12px; top: -60px; z-index: 100;
        background: var(--ink); color: #fff; padding: 10px 14px; border-radius: var(--radius-sm);
        transition: top .16s var(--ease);
    }
    .skip-link:focus { top: 12px; }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: .001ms !important; animation-iteration-count: 1 !important; transition-duration: .001ms !important; }
    }
</style>
