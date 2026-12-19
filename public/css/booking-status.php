:root {
    --bs-bg: #f6f7f9;
    --bs-card: #ffffff;
    --bs-text: #1f2937;
    --bs-muted: #6b7280;
    --bs-primary: #0f766e;
    --bs-border: #e5e7eb;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: system-ui, -apple-system, sans-serif;
    background: var(--bs-bg);
    color: var(--bs-text);
}

.bs-header {
    background: var(--bs-card);
    border-bottom: 1px solid var(--bs-border);
    padding: 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.bs-brand {
    font-weight: 700;
    color: var(--bs-primary);
    text-decoration: none;
    font-size: 1.1rem;
}

.bs-nav {
    display: flex;
    gap: 16px;
}

.bs-nav a {
    color: var(--bs-text);
    text-decoration: none;
}

.bs-container {
    max-width: 960px;
    margin: 32px auto;
    padding: 0 20px;
}

.bs-card {
    background: var(--bs-card);
    border: 1px solid var(--bs-border);
    border-radius: 12px;
    padding: 24px;
}

.bs-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
}

.bs-table th,
.bs-table td {
    text-align: left;
    padding: 12px;
    border-bottom: 1px solid var(--bs-border);
}

.bs-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.85rem;
    background: #ecfdf5;
    color: #065f46;
}