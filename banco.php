:root {
    --red: #c0392b;
    --red-dark: #962d22;
    --bg-dark: #0a0a0a;
    --card-bg: #161616;
    --card-hover: #202020;
    --text-primary: #ffffff;
    --text-secondary: #dddddd;
    --text-muted: #bbbbbb;
    --border: #2c2c2c;
}

* {
    color-scheme: dark;
}

body {
    background-color: var(--bg-dark);
    color: var(--text-primary);
    font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
}

/* Sidebar */
.bg-red-dark {
    background-color: var(--red);
}
.sidebar-icon {
    transition: all 0.2s ease;
    color: white;
}
.sidebar-icon:hover {
    transform: scale(1.1);
    color: #ffdddd !important;
}

/* Cards */
.card {
    background-color: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.6);
}
.card-header, .card-footer {
    background-color: transparent;
    border-color: var(--border);
}

/* Botões */
.btn-red {
    background-color: var(--red);
    border: none;
    color: white;
    font-weight: 600;
    padding: 8px 20px;
    border-radius: 40px;
    transition: 0.2s;
}
.btn-red:hover {
    background-color: var(--red-dark);
    color: white;
}
.btn-outline-red {
    border: 1px solid var(--red);
    color: var(--red);
    background: transparent;
    border-radius: 40px;
    font-weight: 600;
}
.btn-outline-red:hover {
    background-color: var(--red);
    color: white;
}

/* Formulários */
.form-control, .form-select {
    background-color: #222;
    border: 1px solid #3a3a3a;
    color: white;
    border-radius: 12px;
    padding: 10px 15px;
}
.form-control:focus, .form-select:focus {
    background-color: #2a2a2a;
    color: white;
    border-color: var(--red);
    box-shadow: 0 0 0 0.2rem rgba(192,57,43,0.3);
}
.form-label {
    font-weight: 500;
    margin-bottom: 6px;
    color: var(--text-secondary);
}
.form-text, .text-muted {
    color: var(--text-muted) !important;
}

/* Avatares */
.avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--red);
}
.avatar-lg {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--red);
}

/* Posts */
.post {
    background-color: #1a1a1a;
    border-radius: 20px;
    padding: 1.2rem;
    margin-bottom: 1rem;
    border: 1px solid var(--border);
}
.post:hover {
    background-color: #222;
}
.post p, .post-conteudo {
    color: var(--text-primary);
}
.post .text-muted, .post small {
    color: var(--text-muted) !important;
}
.post strong {
    color: white;
}

/* Botão de curtir */
.btn-like {
    background: none;
    border: none;
    color: var(--text-secondary);
    font-weight: 500;
    transition: 0.2s;
}
.btn-like:hover {
    color: var(--red);
}
.curtidas-count {
    font-size: 0.85rem;
    color: var(--text-muted);
}

/* Cards de usuário (busca) */
.usuario-card {
    background-color: #1a1a1a;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 12px 16px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.usuario-card .fw-bold {
    color: white;
}
.usuario-card .text-muted {
    color: var(--text-muted) !important;
}

/* Badges */
.badge {
    background-color: #2c2c2c;
    color: var(--text-secondary);
    padding: 6px 12px;
    border-radius: 30px;
    font-weight: normal;
}

/* Alertas */
.alert-success {
    background-color: #1e4620;
    color: #d0f0c0;
    border: none;
}
.alert-danger {
    background-color: #7a1f1f;
    color: #ffcccc;
    border: none;
}

/* Links */
a:not(.btn) {
    color: var(--text-secondary);
    text-decoration: none;
}
a:not(.btn):hover {
    color: white;
    text-decoration: underline;
}

/* Separadores */
hr {
    background-color: var(--border);
    opacity: 0.5;
}