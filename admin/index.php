<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Stake Prime &middot; Administrator Control Center</title>
  <link rel="manifest" href="../manifest.json">
  <meta name="theme-color" content="#2e47ff">
  <link rel="icon" type="image/svg+xml" href="../assets/img/prime_stake_icon.svg">
  <link rel="icon" type="image/png" sizes="192x192" href="../assets/img/icon-192.png">
  <link rel="apple-touch-icon" href="../assets/img/apple-touch-icon.png">

  <!-- Google Fonts: Sora & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">

  <!-- FontAwesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous">

  <!-- Chart.js for Interactive Visual Analytics (Local with Fallbacks) -->
  <script src="js/chart.min.js"></script>
  <script>window.Chart || document.write('<script src="../assets/js/chart.min.js"><\/script>');</script>
  <script>window.Chart || document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');</script>

  <!-- Admin Custom Stylesheet -->
  <style>
/* Stake Prime - Advanced Admin Dashboard Stylesheet */
:root {
  --bg-body: #080c24;
  --bg-sidebar: #0d1338;
  --bg-card: #111842;
  --bg-card-hover: #172159;
  --bg-input: #090e2b;
  --bg-modal: #0f163b;
  --border: #1e295e;
  --border-light: #2b3a80;
  
  --primary: #2e47ff;
  --primary-hover: #4b61ff;
  --primary-glow: rgba(46, 71, 255, 0.28);
  --accent: #ffe600;
  --accent-glow: rgba(255, 230, 0, 0.22);
  --danger: #ef4444;
  --danger-glow: rgba(239, 68, 68, 0.2);
  --warning: #f59e0b;
  --warning-glow: rgba(245, 158, 11, 0.2);
  --success: #10b981;
  --purple: #a855f7;

  --text-main: #f8fafc;
  --text-muted: #94a3b8;
  --text-dim: #64748b;

  --font-display: 'Sora', system-ui, -apple-system, sans-serif;
  --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  
  --sidebar-w: 260px;
  --header-h: 70px;
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --radius-full: 9999px;
  --transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  --shadow-card: 0 4px 20px -2px rgba(0, 0, 0, 0.45);
  --shadow-glow: 0 0 25px rgba(46, 71, 255, 0.2);
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg-body);
  color: var(--text-main);
  min-height: 100vh;
  line-height: 1.5;
  overflow-x: hidden;
  -webkit-font-smoothing: antialiased;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}
::-webkit-scrollbar-track {
  background: var(--bg-body);
}
::-webkit-scrollbar-thumb {
  background: var(--border-light);
  border-radius: var(--radius-full);
}
::-webkit-scrollbar-thumb:hover {
  background: var(--text-dim);
}

a {
  color: inherit;
  text-decoration: none;
}

button, input, select, textarea {
  font-family: inherit;
  font-size: inherit;
  color: inherit;
  border: none;
  outline: none;
  background: none;
}

button {
  cursor: pointer;
  transition: var(--transition);
}

/* Typography Helpers */
.num {
  font-family: var(--font-display);
  font-variant-numeric: tabular-nums;
  font-weight: 700;
}

/* App Shell Layout */
.admin-shell {
  display: flex;
  min-height: 100vh;
}

/* Sidebar */
.sidebar {
  width: var(--sidebar-w);
  background: var(--bg-sidebar);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  z-index: 100;
  transition: transform 0.3s ease;
}

.brand-header {
  height: var(--header-h);
  padding: 0 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1px solid var(--border);
}

.brand-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-family: var(--font-display);
  font-weight: 800;
  font-size: 14px;
  color: #fff;
  letter-spacing: -0.02em;
}

.brand-logo .logo-icon {
  width: 38px;
  height: 38px;
  background: linear-gradient(135deg, #281ce8, #2e47ff);
  border-radius: 10px;
  display: grid;
  place-items: center;
  color: #ffe600;
  font-size: 14px;
  box-shadow: 0 4px 12px rgba(46, 71, 255, 0.4);
}

.brand-logo .admin-tag {
  font-size: 9px;
  text-transform: uppercase;
  background: rgba(46, 71, 255, 0.18);
  color: #ffe600;
  padding: 2px 6px;
  border-radius: 4px;
  font-weight: 700;
  letter-spacing: 0.05em;
  margin-left: 4px;
}

.sidebar-nav {
  flex: 1;
  overflow-y: auto;
  padding: 16px 12px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.nav-section-title {
  font-size: 9px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--text-dim);
  padding: 12px 10px 4px;
  margin-top: 6px;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 12px;
  border-radius: var(--radius-sm);
  color: var(--text-muted);
  font-size: 10.5px;
  font-weight: 500;
  transition: var(--transition);
  position: relative;
}

.nav-link:hover {
  background: rgba(255, 255, 255, 0.04);
  color: var(--text-main);
}

.nav-link.active {
  background: rgba(46, 71, 255, 0.16);
  color: #ffe600;
  font-weight: 600;
}

.nav-link.active::before {
  content: '';
  position: absolute;
  left: 0;
  top: 6px;
  bottom: 6px;
  width: 3px;
  background: var(--primary);
  border-radius: 0 4px 4px 0;
  box-shadow: 0 0 10px var(--primary);
}

.nav-link i {
  width: 20px;
  font-size: 11.5px;
  text-align: center;
}

.nav-badge {
  margin-left: auto;
  font-size: 9px;
  font-weight: 700;
  padding: 2px 7px;
  border-radius: 10px;
  background: var(--bg-card);
  color: var(--text-muted);
}

.nav-badge.alert {
  background: var(--danger);
  color: #fff;
}

.nav-badge.pulse {
  background: rgba(46, 71, 255, 0.22);
  color: #ffe600;
  animation: pulse-badge 2s infinite;
}

@keyframes pulse-badge {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.6; }
}

.sidebar-footer {
  padding: 14px;
  border-top: 1px solid var(--border);
  background: rgba(11, 17, 32, 0.5);
}

.admin-profile-pill {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px;
  border-radius: var(--radius-sm);
  background: rgba(255, 255, 255, 0.03);
}

.admin-avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: linear-gradient(135deg, #1e293b, #334155);
  display: grid;
  place-items: center;
  font-weight: 700;
  font-size: 10px;
  color: var(--primary-hover);
  border: 1px solid var(--border-light);
}

.admin-info {
  flex: 1;
  min-width: 0;
}

.admin-info .name {
  font-size: 9.5px;
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.admin-info .role {
  font-size: 9px;
  color: var(--text-dim);
}

/* Main Content Area */
.main-wrapper {
  flex: 1;
  margin-left: var(--sidebar-w);
  display: flex;
  flex-direction: column;
  min-width: 0;
}

/* Top Navbar */
.top-nav {
  height: var(--header-h);
  background: rgba(15, 23, 42, 0.85);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--border);
  position: sticky;
  top: 0;
  z-index: 90;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 28px;
}

.top-nav-left {
  display: flex;
  align-items: center;
  gap: 16px;
}

.sidebar-toggle-btn {
  display: none;
  font-size: 14px;
  color: var(--text-muted);
  padding: 8px;
}

.current-page-title {
  font-family: var(--font-display);
  font-size: 14px;
  font-weight: 700;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 10px;
}

.top-nav-center {
  flex: 1;
  max-width: 380px;
  margin: 0 20px;
}

.admin-search-bar {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 14px;
  transition: var(--transition);
}

.admin-search-bar:focus-within {
  border-color: var(--primary);
  box-shadow: 0 0 0 2px var(--primary-glow);
}

.admin-search-bar i {
  color: var(--text-dim);
  font-size: 11px;
}

.admin-search-bar input {
  width: 100%;
  font-size: 10px;
  color: var(--text-main);
}

.top-nav-right {
  display: flex;
  align-items: center;
  gap: 14px;
}

/* Portal Role Switcher Pill */
.role-switcher {
  display: flex;
  align-items: center;
  gap: 8px;
  background: var(--bg-card);
  border: 1px solid var(--border);
  padding: 4px 6px 4px 10px;
  border-radius: var(--radius-sm);
}

.role-switcher span {
  font-size: 9px;
  font-weight: 600;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.role-select {
  background: var(--bg-body);
  border: 1px solid var(--border-light);
  color: var(--primary-hover);
  font-size: 9px;
  font-weight: 600;
  padding: 4px 8px;
  border-radius: 6px;
  cursor: pointer;
}

/* System Health Guard Status */
.health-pill {
  display: flex;
  align-items: center;
  gap: 7px;
  font-size: 9px;
  font-weight: 600;
  padding: 6px 12px;
  background: rgba(16, 185, 129, 0.12);
  border: 1px solid rgba(16, 185, 129, 0.25);
  color: #34d399;
  border-radius: var(--radius-full);
}

.health-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #10b981;
  box-shadow: 0 0 8px #10b981;
  animation: health-blink 1.8s infinite;
}

@keyframes health-blink {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.4; transform: scale(0.85); }
}

.icon-button {
  width: 38px;
  height: 38px;
  border-radius: var(--radius-sm);
  background: var(--bg-card);
  border: 1px solid var(--border);
  display: grid;
  place-items: center;
  color: var(--text-muted);
  position: relative;
}

.icon-button:hover {
  color: var(--text-main);
  border-color: var(--border-light);
}

.icon-button .badge-dot {
  position: absolute;
  top: 7px;
  right: 7px;
  width: 7px;
  height: 7px;
  background: var(--danger);
  border-radius: 50%;
  border: 2px solid var(--bg-card);
}

/* Page Content View Container */
.content-area {
  padding: 28px;
  flex: 1;
}

.page-view {
  display: none;
  animation: fadeIn 0.25s ease forwards;
}

.page-view.active {
  display: block;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(6px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Page Headers */
.view-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 14px;
}

.view-header h2 {
  font-family: var(--font-display);
  font-size: 17px;
  font-weight: 700;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 10px;
}

.view-header p {
  color: var(--text-muted);
  font-size: 10.5px;
  margin-top: 2px;
}

.view-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

/* Buttons */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 9px 16px;
  border-radius: var(--radius-sm);
  font-size: 10.5px;
  font-weight: 600;
  transition: var(--transition);
  cursor: pointer;
  white-space: nowrap;
}

.btn-primary {
  background: var(--primary);
  color: #fff;
  box-shadow: 0 4px 12px var(--primary-glow);
}

.btn-primary:hover {
  background: var(--primary-hover);
  transform: translateY(-1px);
}

.btn-secondary {
  background: var(--bg-card);
  color: var(--text-main);
  border: 1px solid var(--border-light);
}

.btn-secondary:hover {
  background: var(--bg-card-hover);
  border-color: var(--text-dim);
}

.btn-danger {
  background: rgba(239, 68, 68, 0.15);
  color: #f87171;
  border: 1px solid rgba(239, 68, 68, 0.3);
}

.btn-danger:hover {
  background: var(--danger);
  color: #fff;
}

.btn-warning {
  background: rgba(245, 158, 11, 0.18);
  color: #fbbf24;
  border: 1px solid rgba(245, 158, 11, 0.35);
}

.btn-warning:hover {
  background: #f59e0b;
  color: #000;
}

.btn-sm {
  padding: 6px 10px;
  font-size: 9px;
  border-radius: 6px;
}

.btn-xs {
  padding: 3px 7px;
  font-size: 8.5px;
  border-radius: 4px;
  white-space: nowrap;
}

/* Stat Cards Grid */
.stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 18px;
  margin-bottom: 24px;
}

.stat-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 20px;
  position: relative;
  overflow: hidden;
  transition: var(--transition);
}

.stat-card:hover {
  border-color: var(--border-light);
  transform: translateY(-2px);
  box-shadow: var(--shadow-card);
}

.stat-card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.stat-label {
  font-size: 9.5px;
  font-weight: 600;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.stat-icon {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  display: grid;
  place-items: center;
  font-size: 14px;
}

.stat-icon.green { background: rgba(10, 182, 70, 0.14); color: var(--primary-hover); }
.stat-icon.blue { background: rgba(56, 189, 248, 0.14); color: var(--accent); }
.stat-icon.amber { background: rgba(245, 158, 11, 0.14); color: var(--warning); }
.stat-icon.purple { background: rgba(168, 85, 247, 0.14); color: var(--purple); }
.stat-icon.red { background: rgba(239, 68, 68, 0.14); color: var(--danger); }

.stat-val {
  font-size: 18.5px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.02em;
}

.stat-bottom {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 8px;
  font-size: 9px;
}

.trend-pill {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-weight: 700;
  font-size: 9px;
  padding: 2px 6px;
  border-radius: 4px;
}

.trend-pill.up { background: rgba(16, 185, 129, 0.15); color: #34d399; }
.trend-pill.down { background: rgba(239, 68, 68, 0.15); color: #f87171; }
.trend-note { color: var(--text-dim); }

/* Dashboard Chart Row */
.chart-row {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 20px;
  margin-bottom: 24px;
}

@media (max-width: 1024px) {
  .chart-row { grid-template-columns: 1fr; }
}

.card-panel {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 22px;
  box-shadow: var(--shadow-card);
}

.panel-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 18px;
  gap: 12px;
}

.panel-header h3 {
  font-family: var(--font-display);
  font-size: 12.5px;
  font-weight: 700;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 8px;
}

.chart-container {
  position: relative;
  height: 280px;
  width: 100%;
}

/* Quick Filter Bars */
.filter-bar {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
  flex-wrap: wrap;
  background: var(--bg-card);
  border: 1px solid var(--border);
  padding: 12px 16px;
  border-radius: var(--radius-md);
}

.filter-input-wrap {
  display: flex;
  align-items: center;
  gap: 8px;
  background: var(--bg-body);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 7px 12px;
  font-size: 10px;
}

.filter-input-wrap input {
  color: #fff;
  min-width: 180px;
}

.filter-select {
  background: var(--bg-body);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 7px 12px;
  font-size: 10px;
  color: var(--text-main);
  cursor: pointer;
}

.filter-pills {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-left: auto;
}

.filter-pill {
  padding: 6px 12px;
  border-radius: var(--radius-full);
  font-size: 9px;
  font-weight: 600;
  background: var(--bg-body);
  color: var(--text-muted);
  border: 1px solid var(--border);
  cursor: pointer;
  transition: var(--transition);
}

.filter-pill.active {
  background: var(--primary);
  color: #fff;
  border-color: var(--primary);
}

/* Data Tables */
.table-responsive {
  width: 100%;
  overflow-x: auto;
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  background: var(--bg-card);
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 10.5px;
  text-align: left;
}

.admin-table th {
  background: rgba(11, 17, 32, 0.7);
  padding: 13px 16px;
  font-weight: 700;
  font-size: 9px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text-dim);
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}

.admin-table td {
  padding: 14px 16px;
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
  color: var(--text-main);
}

.admin-table tbody tr:hover {
  background: rgba(255, 255, 255, 0.02);
}

.admin-table tbody tr:last-child td {
  border-bottom: none;
}

/* Table Avatar & User Details */
.user-meta-cell {
  display: flex;
  align-items: center;
  gap: 12px;
}

.user-avatar-sm {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: linear-gradient(135deg, #1fd062, #0a9a3d);
  display: grid;
  place-items: center;
  font-weight: 700;
  color: #fff;
  font-size: 10px;
  flex-shrink: 0;
}

.user-name-title {
  font-weight: 600;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 6px;
}

.user-email-sub {
  font-size: 9px;
  color: var(--text-dim);
}

/* Status Badges */
.badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 9px;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: var(--radius-full);
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

.badge-success { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.25); }
.badge-warning { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.25); }
.badge-danger { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25); }
.badge-info { background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.25); }
.badge-purple { background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.25); }
.badge-gray { background: rgba(148, 163, 184, 0.15); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.25); }

/* Table Action Buttons Group */
.table-actions {
  display: flex;
  align-items: center;
  gap: 6px;
}

.action-btn {
  width: 32px;
  height: 32px;
  border-radius: 6px;
  background: var(--bg-body);
  border: 1px solid var(--border);
  color: var(--text-muted);
  display: grid;
  place-items: center;
  font-size: 10px;
  transition: var(--transition);
}

.action-btn:hover {
  background: var(--bg-card-hover);
  color: #fff;
  border-color: var(--border-light);
}

.action-btn.approve:hover {
  background: var(--primary);
  color: #fff;
  border-color: var(--primary);
}

.action-btn.decline:hover {
  background: var(--danger);
  color: #fff;
  border-color: var(--danger);
}

/* Team Emblem Preview Widget */
.emblem-badge-wrap {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
}

.emblem-badge-wrap svg {
  width: 42px;
  height: 42px;
}

/* Modals */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(4, 8, 18, 0.75);
  backdrop-filter: blur(6px);
  z-index: 1000;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.modal-overlay.active {
  display: flex;
  animation: modalFadeIn 0.2s ease forwards;
}

@keyframes modalFadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.modal-card {
  background: var(--bg-modal);
  border: 1px solid var(--border-light);
  border-radius: var(--radius-lg);
  width: 100%;
  max-width: 520px;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
  overflow: hidden;
  animation: modalScale 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes modalScale {
  from { transform: scale(0.96) translateY(10px); }
  to { transform: scale(1) translateY(0); }
}

.modal-header {
  padding: 18px 24px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.modal-header h3 {
  font-family: var(--font-display);
  font-size: 13px;
  font-weight: 700;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 10px;
}

.modal-close-btn {
  color: var(--text-muted);
  font-size: 12.5px;
  padding: 4px;
}

.modal-close-btn:hover {
  color: #fff;
}

.modal-body {
  padding: 24px;
  max-height: 75vh;
  overflow-y: auto;
}

.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid var(--border);
  background: rgba(11, 17, 32, 0.4);
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 12px;
}

/* Form Groups */
.form-group {
  margin-bottom: 18px;
}

.form-group label {
  display: block;
  font-size: 9.5px;
  font-weight: 600;
  color: var(--text-muted);
  margin-bottom: 6px;
}

.form-input {
  width: 100%;
  background: var(--bg-input);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 10px 14px;
  font-size: 10.5px;
  color: #fff;
  transition: var(--transition);
}

.form-input:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 2px var(--primary-glow);
}

.form-input:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.form-hint {
  font-size: 9px;
  color: var(--text-dim);
  margin-top: 5px;
}

/* Switch / Toggle Checkbox */
.switch-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
  padding: 8px 0;
}

.switch-label span {
  font-size: 10.5px;
  font-weight: 500;
}

.switch-toggle {
  position: relative;
  width: 44px;
  height: 24px;
  background: var(--border-light);
  border-radius: var(--radius-full);
  transition: var(--transition);
}

.switch-toggle::after {
  content: '';
  position: absolute;
  top: 2px;
  left: 2px;
  width: 20px;
  height: 20px;
  background: #fff;
  border-radius: 50%;
  transition: var(--transition);
}

input[type="checkbox"]:checked + .switch-toggle {
  background: var(--primary);
}

input[type="checkbox"]:checked + .switch-toggle::after {
  transform: translateX(20px);
}

/* Live Traffic & Resource Guard Meters */
.guard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
  margin-bottom: 24px;
}

.meter-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 20px;
}

.meter-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

.meter-bar-track {
  width: 100%;
  height: 10px;
  background: var(--bg-body);
  border-radius: var(--radius-full);
  overflow: hidden;
  margin: 10px 0;
  position: relative;
}

.meter-bar-fill {
  height: 100%;
  border-radius: var(--radius-full);
  transition: width 0.5s ease;
}

.meter-bar-fill.green { background: linear-gradient(90deg, #10b981, #34d399); }
.meter-bar-fill.amber { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
.meter-bar-fill.red { background: linear-gradient(90deg, #ef4444, #f87171); }
.meter-bar-fill.blue { background: linear-gradient(90deg, #38bdf8, #0284c7); }

.log-terminal {
  background: #060913;
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 14px;
  font-family: 'Consolas', 'Courier New', monospace;
  font-size: 9px;
  color: #38bdf8;
  max-height: 240px;
  overflow-y: auto;
  line-height: 1.6;
}

.log-entry {
  display: flex;
  gap: 12px;
  padding: 2px 0;
  border-bottom: 1px dashed rgba(255, 255, 255, 0.05);
}

.log-entry.threat { color: #f87171; }
.log-entry.block { color: #fbbf24; }
.log-entry.ok { color: #34d399; }
.log-time { color: var(--text-dim); }

/* Odds & Markets Calculator Grid */
.odds-calc-box {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 22px;
  margin-bottom: 24px;
}

.odds-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
  gap: 14px;
  margin-top: 14px;
}

.odd-item {
  background: var(--bg-body);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 12px;
  text-align: center;
  position: relative;
  transition: var(--transition);
}

.odd-item:focus-within, .odd-item.active {
  border-color: var(--primary);
  box-shadow: 0 0 0 2px var(--primary-glow);
}

.odd-item .odd-label {
  font-size: 9px;
  font-weight: 700;
  color: var(--text-dim);
  text-transform: uppercase;
  margin-bottom: 6px;
}

.odd-item .odd-val-input {
  width: 100%;
  text-align: center;
  font-family: var(--font-display);
  font-size: 15.5px;
  font-weight: 800;
  color: #fff;
}

.odd-item .calculated-tag {
  font-size: 9px;
  color: var(--accent);
  margin-top: 4px;
  display: block;
}

/* Match Clock Controller Widget */
.clock-widget {
  display: flex;
  align-items: center;
  gap: 14px;
  background: var(--bg-body);
  border: 1px solid var(--border-light);
  padding: 8px 16px;
  border-radius: var(--radius-sm);
}

.clock-timer {
  font-family: var(--font-display);
  font-size: 17px;
  font-weight: 800;
  color: var(--primary-hover);
  letter-spacing: 0.04em;
  display: flex;
  align-items: center;
  gap: 6px;
}

.clock-controls {
  display: flex;
  align-items: center;
  gap: 6px;
}

/* Payment Gateway Service Cards */
.gateway-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 20px;
}

.gateway-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 22px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.gateway-card.active-service {
  border-color: var(--primary);
  box-shadow: 0 0 20px rgba(10, 182, 70, 0.15);
}

.gateway-card.active-service::before {
  content: 'ACTIVE SERVICE';
  position: absolute;
  top: 14px;
  right: -32px;
  transform: rotate(45deg);
  background: var(--primary);
  color: #fff;
  font-size: 8px;
  font-weight: 800;
  letter-spacing: 0.08em;
  padding: 4px 34px;
}

.gateway-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 14px;
}

.gateway-icon {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.05);
  display: grid;
  place-items: center;
  font-size: 15.5px;
  color: var(--accent);
}

/* Toast Notification */
.admin-toast {
  position: fixed;
  bottom: 24px;
  right: 24px;
  background: #1e293b;
  border: 1px solid var(--border-light);
  color: #fff;
  padding: 12px 20px;
  border-radius: var(--radius-sm);
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 10.5px;
  font-weight: 600;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  z-index: 9999;
  transform: translateY(100px);
  opacity: 0;
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
  pointer-events: none;
}

.admin-toast.show {
  transform: translateY(0);
  opacity: 1;
  pointer-events: auto;
}

.admin-toast.success i { color: var(--primary-hover); }
.admin-toast.error i { color: var(--danger); }
.admin-toast.info i { color: var(--accent); }

/* Subadmin Styling & Dynamic Color Integration */
.subadmin-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: var(--radius-full);
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 0.02em;
  white-space: nowrap;
}

.sub-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  display: inline-block;
  box-shadow: 0 0 6px currentColor;
}

.subadmin-row {
  transition: background-color 0.2s ease, transform 0.2s ease;
}

.subadmin-row:hover {
  filter: brightness(1.12);
}

.dash-subadmin-bar {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 16px 20px;
  margin-bottom: 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 16px;
}

.dash-subadmin-title {
  display: flex;
  align-items: center;
  gap: 10px;
}

.dash-subadmin-title h4 {
  font-family: var(--font-display);
  font-size: 11.5px;
  font-weight: 700;
  color: #fff;
  margin: 0;
}

.dash-subadmin-count-badge {
  background: rgba(46, 71, 255, 0.18);
  color: #ffe600;
  border: 1px solid rgba(46, 71, 255, 0.35);
  padding: 3px 10px;
  border-radius: var(--radius-full);
  font-size: 9px;
  font-weight: 700;
}

.dash-subadmin-filter-group {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.dash-subadmin-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 6px 12px;
  border-radius: var(--radius-full);
  font-size: 9px;
  font-weight: 600;
  background: var(--bg-body);
  color: var(--text-muted);
  border: 1px solid var(--border);
  cursor: pointer;
  transition: var(--transition);
}

.dash-subadmin-btn:hover {
  color: #fff;
  border-color: var(--border-light);
}

.dash-subadmin-btn.active {
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  border-color: #fff;
  box-shadow: 0 0 10px rgba(255, 255, 255, 0.15);
}

.color-swatch-picker {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 8px;
}

.swatch-btn {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: 2px solid rgba(255, 255, 255, 0.3);
  cursor: pointer;
  transition: transform 0.15s ease;
}

.swatch-btn:hover, .swatch-btn.active {
  transform: scale(1.18);
  border-color: #fff;
}

/* Responsive Media Queries */
@media (max-width: 900px) {
  .sidebar {
    transform: translateX(-100%);
  }
  .sidebar.open {
    transform: translateX(0);
  }
  .main-wrapper {
    margin-left: 0;
  }
  .sidebar-toggle-btn {
    display: block;
  }
  .content-area {
    padding: 18px;
  }
  .admin-search-bar {
    display: none;
  }
}



/* Always-visible logout button in the top bar */
.btn-logout {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  height: 38px;
  padding: 0 14px;
  border-radius: 10px;
  background: rgba(239, 68, 68, 0.12);
  border: 1px solid rgba(239, 68, 68, 0.45);
  color: #fca5a5;
  font-family: inherit;
  font-size: 10px;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
  transition: background 0.2s ease, color 0.2s ease;
}
.btn-logout:hover { background: #ef4444; color: #fff; }
@media (max-width: 600px) { .btn-logout span { display: none; } .btn-logout { padding: 0 11px; } }


/* ---- Global subadmin + date filter bar ---- */
.global-filter { margin-bottom: 14px; }
.gf-row {
  display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
  background: var(--bg-card); border: 1px solid var(--border);
  border-radius: var(--radius-md); padding: 10px 14px;
}
.gf-group { display: flex; align-items: center; gap: 8px; color: var(--text-dim); }
.gf-locked {
  display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 8px;
  background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: #fff; font-weight: 600;
}
.gf-custom { display: flex; align-items: center; gap: 8px; color: var(--text-dim); }
.gf-custom input[type="date"] {
  background: var(--bg-body); border: 1px solid var(--border); color: #fff;
  border-radius: 8px; padding: 6px 10px; font-family: inherit; color-scheme: dark;
}
.gf-showing { margin-left: auto; color: var(--text-dim); }
.gf-showing b { color: #fff; }

.range-summary { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
.sum-pill {
  display: flex; flex-direction: column; gap: 2px; min-width: 130px;
  background: var(--bg-card); border: 1px solid var(--border); border-radius: 10px; padding: 8px 14px;
}
.sum-pill span { color: var(--text-dim); font-size: 9px; text-transform: uppercase; letter-spacing: .04em; }
.sum-pill b { color: #fff; font-size: 11.5px; }
@media (max-width: 700px) { .gf-showing { margin-left: 0; width: 100%; } }

/* Overall type scale (default text reduced from 16px) */
html { font-size: 12.5px; }
body { font-size: 12.5px; }


/* ---- Schedule: Manual vs API rows ---- */
.admin-table tr.src-row.src-manual > td { background: rgba(168, 85, 247, 0.11); }
.admin-table tr.src-row.src-api > td { background: rgba(56, 189, 248, 0.09); }
.admin-table tr.src-row.src-manual > td:first-child { box-shadow: inset 4px 0 0 #a855f7; }
.admin-table tr.src-row.src-api > td:first-child { box-shadow: inset 4px 0 0 #38bdf8; }
.admin-table tr.src-row.src-manual:hover > td { background: rgba(168, 85, 247, 0.18); }
.admin-table tr.src-row.src-api:hover > td { background: rgba(56, 189, 248, 0.16); }

.src-tag {
  display: inline-block; padding: 3px 10px; border-radius: 9999px; font-weight: 800;
  font-size: 9px; letter-spacing: .06em; border: 1px solid transparent;
}
.src-tag.manual { background: rgba(168, 85, 247, 0.22); color: #d8b4fe; border-color: rgba(168, 85, 247, 0.5); }
.src-tag.api { background: rgba(56, 189, 248, 0.2); color: #7dd3fc; border-color: rgba(56, 189, 248, 0.5); }

.src-legend { display: flex; gap: 18px; flex-wrap: wrap; margin-bottom: 10px; color: var(--text-dim); font-size: 10.5px; }
.src-legend span { display: inline-flex; align-items: center; gap: 6px; }
.src-swatch { width: 14px; height: 14px; border-radius: 4px; display: inline-block; }
.src-swatch.manual { background: rgba(168, 85, 247, 0.55); }
.src-swatch.api { background: rgba(56, 189, 248, 0.55); }

.odds-1x2 { display: flex; gap: 6px; }
.odds-1x2 span {
  display: flex; flex-direction: column; align-items: center; min-width: 40px; padding: 3px 6px;
  background: var(--bg-body); border: 1px solid var(--border); border-radius: 6px;
}
.odds-1x2 i { font-style: normal; font-size: 9px; color: var(--text-dim); }
.odds-1x2 b { color: #fff; font-size: 11px; }

.sched-actions { flex-wrap: wrap; }
.sched-actions .btn[disabled] { opacity: .4; cursor: not-allowed; }

.dir-row {
  display: grid; grid-template-columns: 52px 95px 1fr auto; gap: 8px; align-items: end;
  padding: 8px 10px; margin-bottom: 8px; background: var(--bg-body);
  border: 1px solid var(--border); border-radius: var(--radius-sm);
}
.dir-row label { display: flex; flex-direction: column; gap: 4px; font-size: 9.5px; color: var(--text-dim); }
.dir-n { font-weight: 700; color: var(--primary-hover); padding-bottom: 8px; }
.dir-preview {
  margin-top: 12px; padding: 10px 12px; border-radius: var(--radius-sm);
  background: rgba(10, 182, 70, 0.08); border: 1px dashed rgba(10, 182, 70, 0.4); color: var(--text-muted);
}
.dir-locked {
  margin-bottom: 12px; padding: 10px 12px; border-radius: var(--radius-sm);
  background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5;
}

/* Compact layout so every schedule column (incl. Actions) fits without side-scrolling */
#view-schedule .admin-table th, #view-schedule .admin-table td { padding: 10px 9px; }
#view-schedule .clock-widget { flex-direction: column; align-items: flex-start; gap: 6px; padding: 6px 10px; }
#view-schedule .clock-timer { font-size: 14px; }
#view-schedule .sched-actions { display: grid; grid-template-columns: auto auto; gap: 6px; justify-content: start; }
#view-schedule .sched-actions .action-btn { justify-self: start; }
#view-schedule .odds-1x2 span { min-width: 36px; padding: 3px 5px; }


/* ---- Traffic & DDoS Protection Console ---- */
.tg-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; margin-bottom: 20px; }
.tg-kpis .stat-card { padding: 16px 18px; }
.tg-of { font-size: 0.8em; color: var(--text-dim); font-weight: 500; }
.tg-card-foot { display: flex; justify-content: space-between; align-items: center; gap: 8px; font-size: 9.5px; color: var(--text-dim); margin-top: 6px; }
.tg-status { font-weight: 700; letter-spacing: 0.05em; color: #34d399; }
.tg-status.warn { color: #fbbf24; }
.tg-status.bad { color: #f87171; }
.tg-status.off { color: var(--text-dim); }
.tg-chart-row { display: grid; grid-template-columns: 2fr 1fr; gap: 18px; margin-bottom: 20px; }
.tg-chart-box { position: relative; height: 260px; }
.tg-donut-box { height: 220px; }
.tg-live { display: inline-flex; align-items: center; gap: 6px; font-size: 9.5px; color: #34d399; white-space: nowrap; }
.tg-dot { width: 6px; height: 6px; border-radius: 50%; background: #34d399; animation: tgPulse 1.6s infinite; }
@keyframes tgPulse { 0%,100% { opacity: 1; } 50% { opacity: .3; } }
.tg-settings { display: grid; grid-template-columns: minmax(240px, 1fr) 3fr; gap: 20px; align-items: start; }
.tg-toggles { display: flex; flex-direction: column; gap: 10px; }
.tg-toggle { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 12px; border: 1px solid var(--border); border-radius: var(--radius-sm); background: var(--bg-body); cursor: pointer; }
.tg-toggle b { display: block; font-size: 11px; color: #fff; }
.tg-toggle small { display: block; font-size: 9.5px; color: var(--text-dim); margin-top: 2px; }
.tg-fields { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; }
.tg-fields .form-group { margin-bottom: 0; }
.tg-scroll { max-height: 340px; overflow-y: auto; }
.tg-mono { font-family: 'Consolas', 'Courier New', monospace; font-size: 10.5px; }
.tg-reset-btn { color: #fbbf24; border-color: rgba(245, 158, 11, .5); }
.tg-attack-btn.on { background: var(--danger); color: #fff; box-shadow: 0 0 0 3px rgba(239, 68, 68, .25); animation: tgPulse 1.4s infinite; }
@media (max-width: 1100px) { .tg-chart-row, .tg-settings { grid-template-columns: 1fr; } }

  </style>

  <!-- Immediate Authentication Guard -->
  <script>
    (function() {
      try {
        var auth = JSON.parse(localStorage.getItem('bs_admin_auth'));
        if (!auth || !auth.role) {
          window.location.replace('login.php');
        }
      } catch (e) {
        window.location.replace('login.php');
      }
    })();
  </script>
</head>
<body>

<div class="admin-shell">
  <!-- SIDEBAR NAVIGATION -->
  <aside class="sidebar" id="sidebar">
    <div class="brand-header">
      <a href="#dashboard" class="brand-logo" onclick="AdminApp.navigateTo('dashboard', event); return false;">
        <div class="logo-icon"><i class="fa-solid fa-bolt"></i></div>
        <span id="brandLogoText">STAKE PRIME <span class="admin-tag">ADMIN</span></span>
      </a>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-title">Core Operations</div>
      <a href="#dashboard" class="nav-link active" data-view="dashboard" onclick="AdminApp.navigateTo('dashboard', event); return false;">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Dashboard</span>
      </a>
      <a href="#users" class="nav-link" data-view="users" onclick="AdminApp.navigateTo('users', event); return false;">
        <i class="fa-solid fa-users-gear"></i>
        <span>User Management</span>
      </a>
      <a href="#deposit-request" class="nav-link" data-view="deposit-request" onclick="AdminApp.navigateTo('deposit-request', event); return false;">
        <i class="fa-solid fa-money-bill-transfer"></i>
        <span>Deposit Request</span>
        <span class="nav-badge alert" id="badgePendingDeposits" style="display:none;">0</span>
      </a>
      <a href="#deposit-history" class="nav-link" data-view="deposit-history" onclick="AdminApp.navigateTo('deposit-history', event); return false;">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Deposit History</span>
      </a>
      <a href="#pending-bets" class="nav-link" data-view="pending-bets" onclick="AdminApp.navigateTo('pending-bets', event); return false;">
        <i class="fa-solid fa-ticket"></i>
        <span>Pending Staked Bets</span>
      </a>
      <a href="#withdrawals" class="nav-link" data-view="withdrawals" onclick="AdminApp.navigateTo('withdrawals', event); return false;">
        <i class="fa-solid fa-hand-holding-dollar"></i>
        <span>Withdrawal Request</span>
        <span class="nav-badge alert" id="badgePendingWithdrawals" style="display:none;">0</span>
      </a>

      <div class="nav-section-title">Sports & Match Engine</div>
      <a href="#live" class="nav-link" data-view="live" onclick="AdminApp.navigateTo('live', event); return false;">
        <i class="fa-solid fa-tower-broadcast"></i>
        <span>Live Matches</span>
        <span class="nav-badge pulse" id="badgeLiveMatches" style="display:none;">0</span>
      </a>
      <a href="#teams" class="nav-link" data-view="teams" onclick="AdminApp.navigateTo('teams', event); return false;">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Team Management</span>
      </a>
      <a href="#import-api" class="nav-link" data-view="import-api" onclick="AdminApp.navigateTo('import-api', event); return false;">
        <i class="fa-solid fa-cloud-arrow-down"></i>
        <span>Import API Matches</span>
        <span class="badge badge-purple" id="badgeApiMatches" style="margin-left:auto;font-size:10px;display:none;"></span>
      </a>
      <a href="#schedule" class="nav-link" data-view="schedule" onclick="AdminApp.navigateTo('schedule', event); return false;">
        <i class="fa-solid fa-calendar-days"></i>
        <span>Schedule & Clock</span>
        <span class="badge badge-purple" id="badgeScheduleCount" style="margin-left:auto;font-size:10px;display:none;"></span>
      </a>

      <div class="nav-section-title">Infrastructure & Safety</div>
      <a href="#traffic-guard" class="nav-link" data-view="traffic-guard" onclick="AdminApp.navigateTo('traffic-guard', event); return false;">
        <i class="fa-solid fa-shield-virus"></i>
        <span>Traffic & Resource Guard</span>
      </a>
      <a href="#gateways" class="nav-link" data-view="gateways" onclick="AdminApp.navigateTo('gateways', event); return false;">
        <i class="fa-solid fa-credit-card"></i>
        <span>Payment Gateways</span>
      </a>
      <a href="#subadmin" class="nav-link" data-view="subadmin" onclick="AdminApp.navigateTo('subadmin', event); return false;">
        <i class="fa-solid fa-user-tie"></i>
        <span>Subadmin System</span>
      </a>
      <a href="#support" class="nav-link" data-view="support" onclick="AdminApp.navigateTo('support', event); return false;">
        <i class="fa-solid fa-headset"></i>
        <span>Help Line & Support</span>
        <span class="nav-badge" id="badgeOpenTickets" style="display:none;">0</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="admin-profile-pill">
        <div class="admin-avatar" id="sidebarAvatar">AD</div>
        <div class="admin-info">
          <div class="name" id="sidebarAdminName">Super Administrator</div>
          <div class="role" id="sidebarAdminRole">Root Authority</div>
        </div>
        <div style="display:flex;align-items:center;gap:4px;">
          <a href="../index.php" class="icon-button" title="Go to Betting Site Home" style="width:30px;height:30px;">
            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:9px;"></i>
          </a>
          <button class="icon-button" onclick="AdminApp.logout()" title="Sign Out of Administrator Session" style="width:30px;height:30px;color:var(--danger);border-color:rgba(239,68,68,0.3);">
            <i class="fa-solid fa-right-from-bracket" style="font-size:9px;"></i>
          </button>
        </div>
      </div>
    </div>
  </aside>

  <!-- MAIN APP WRAPPER -->
  <div class="main-wrapper">
    <!-- TOP NAVIGATION BAR -->
    <header class="top-nav">
      <div class="top-nav-left">
        <button class="sidebar-toggle-btn" id="sidebarToggleBtn" aria-label="Toggle sidebar menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="current-page-title" id="pageTitleText">Admin Dashboard</h1>
      </div>

      <div class="top-nav-center">
        <div class="admin-search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" placeholder="Quick search users, slips, txn refs..." id="globalAdminSearch" oninput="if(event.key==='Enter')AdminApp.showToast('Searching system...','info')">
        </div>
      </div>

      <div class="top-nav-right">
        <div class="health-pill" title="Security & DDoS Protection Status">
          <div class="health-dot"></div>
          <span>DDoS Shield: HIGH</span>
        </div>

        <button class="icon-button" id="topBellBtn" onclick="AdminApp.navigateTo('support')" title="Customer Support Inquiries">
          <i class="fa-solid fa-bell"></i>
          <span class="badge-dot"></span>
        </button>

        <button class="btn-logout" id="topLogoutBtn" onclick="AdminApp.logout()" title="Sign out">
          <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
        </button>
      </div>
    </header>

    <!-- DYNAMIC VIEW PAGES CONTAINER -->
    <main class="content-area">

      <!-- 1. DASHBOARD VIEW -->
      <section id="view-dashboard" class="page-view active">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-chart-pie" style="color:var(--primary)"></i> System Performance & Financial Overview</h2>
            <p>Real-time platform metrics, daily volume, and live server resource capacity.</p>
          </div>
          <div class="view-actions">
            <button class="btn btn-secondary" onclick="AdminApp.navigateTo('deposit-request')"><i class="fa-solid fa-money-bill-transfer"></i> Review Deposits</button>
            <button id="dashScheduleBtn" class="btn btn-primary" onclick="AdminApp.navigateTo('schedule')"><i class="fa-solid fa-plus"></i> Schedule Match</button>
          </div>
        </div>

        <div class="global-filter" data-filter-bar></div>

        <!-- Subadmin Partner Referral Link Banner (Shown only to logged-in Subadmins) -->
        <div id="subadminReferralCard" class="panel" style="display:none;margin-bottom:18px;border:1px solid rgba(46,71,255,0.45);background:linear-gradient(135deg, rgba(40,28,232,0.22), rgba(46,71,255,0.12));">
          <div style="padding:16px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="min-width:220px;flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-link"></i> Partner Referral Link</span>
                <span id="subRefCodeBadge" style="font-family:monospace;font-size:11.5px;font-weight:800;color:#ffe600;background:rgba(255,230,0,0.12);border:1px solid rgba(255,230,0,0.35);padding:2px 9px;border-radius:6px;">CODE</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="subRefLinkInput" type="text" readonly value="" style="flex:1;min-width:220px;height:38px;background:var(--bg-input);border:1px solid var(--border-light);border-radius:8px;padding:0 12px;color:#fff;font-size:12.5px;font-family:monospace;" onclick="this.select();">
              </div>
              <p style="margin:6px 0 0;font-size:11.5px;color:var(--text-muted);">Share this link with players — anyone who signs up with it is automatically attributed to your account.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn btn-primary" onclick="AdminApp.copyMyReferralLink()" style="height:38px;"><i class="fa-solid fa-copy"></i> Copy Referral Link</button>
              <button type="button" class="btn btn-secondary" onclick="AdminApp.copyMyAgentCode()" style="height:38px;"><i class="fa-solid fa-hashtag"></i> Copy Code</button>
            </div>
          </div>
        </div>

        <!-- KPI Metrics Grid -->
        <div class="stat-grid">
          <div class="stat-card" style="cursor:pointer;" onclick="AdminApp.navigateTo('users')" title="Click to view all users in User Management">
            <div class="stat-card-top">
              <span class="stat-label" id="statUsersLabel">Total Registered Users</span>
              <div class="stat-icon green"><i class="fa-solid fa-users"></i></div>
            </div>
            <div class="stat-val num" id="statTotalUsers">0</div>
            <div class="stat-bottom">
              <span class="trend-pill up"><i class="fa-solid fa-users-gear"></i> Manage Users &rarr;</span>
              <span class="trend-note" data-period-note>All-Time</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Active Concurrent Users</span>
              <div class="stat-icon blue"><i class="fa-solid fa-user-check"></i></div>
            </div>
            <div class="stat-val num" id="statActiveUsers">0</div>
            <div class="stat-bottom">
              <span class="trend-pill up"><i class="fa-solid fa-bolt"></i> Live Online</span>
              <span class="trend-note">Server Capacity: 28%</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Total Approved Deposits</span>
              <div class="stat-icon amber"><i class="fa-solid fa-wallet"></i></div>
            </div>
            <div class="stat-val num" id="statTotalDeposits">GHS 0.00</div>
            <div class="stat-bottom">
              <span class="trend-note" data-period-note>All-Time</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Total Declined Deposits</span>
              <div class="stat-icon red"><i class="fa-solid fa-circle-xmark"></i></div>
            </div>
            <div class="stat-val num" id="statTotalDeclined">GHS 0.00</div>
            <div class="stat-bottom">
              <span class="trend-note" data-period-note>All-Time</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Pending Deposit Amount</span>
              <div class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></div>
            </div>
            <div class="stat-val num" id="statPendingDepositAmt">GHS 0.00</div>
            <div class="stat-bottom">
              <span class="trend-note" data-period-note>All-Time</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Total Withdrawals Paid</span>
              <div class="stat-icon purple"><i class="fa-solid fa-hand-holding-dollar"></i></div>
            </div>
            <div class="stat-val num" id="statTotalWithdrawals">GHS 0.00</div>
            <div class="stat-bottom">
              <span class="trend-pill up"><i class="fa-solid fa-check-double"></i> Verified</span>
              <span class="trend-note">&bull; Instant Payouts</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Pending Staked Bets</span>
              <div class="stat-icon red"><i class="fa-solid fa-ticket"></i></div>
            </div>
            <div class="stat-val num" id="statPendingBets">0</div>
            <div class="stat-bottom">
              <span class="trend-note">Active Player Betting Slips</span>
            </div>
          </div>

          <!-- Total Sub-Admins KPI Stat Card -->
          <div id="dashStatSubadmins" class="stat-card" style="cursor:pointer;" onclick="AdminApp.navigateTo('subadmin')" title="View Sub-Admin Partner Network">
            <div class="stat-card-top">
              <span class="stat-label">Total Sub-Admins</span>
              <div class="stat-icon purple" style="background:rgba(2, 132, 199, 0.15);color:#38bdf8;"><i class="fa-solid fa-user-tie"></i></div>
            </div>
            <div class="stat-val num" id="statTotalSubadmins">3</div>
            <div class="stat-bottom">
              <span class="trend-pill up" style="background:rgba(2, 132, 199, 0.15);color:#38bdf8;"><i class="fa-solid fa-network-wired"></i> Network</span>
              <span class="trend-note" id="statActiveSubadminsLabel">&bull; 3 Active Partners</span>
            </div>
          </div>
        </div>

        <!-- Interactive Visual Analytics Charts -->
        <div class="chart-row">
          <div class="card-panel">
            <div class="panel-header">
              <h3><i class="fa-solid fa-chart-line" style="color:var(--primary)"></i> Deposit vs Withdrawal Velocity (GHS)</h3>
              <div class="filter-pills" id="dashChartFilterPills">
                <span class="filter-pill active" id="pillChart7" onclick="AdminApp.setDashboardChartDays(7)" style="cursor:pointer;">7 Days</span>
                <span class="filter-pill" id="pillChart30" onclick="AdminApp.setDashboardChartDays(30)" style="cursor:pointer;">30 Days</span>
              </div>
            </div>
            <div class="chart-container">
              <canvas id="revenueChartCanvas"></canvas>
            </div>
          </div>

          <div class="card-panel">
            <div class="panel-header">
              <h3><i class="fa-solid fa-chart-pie" style="color:var(--accent)"></i> Betting Market Share</h3>
            </div>
            <div class="chart-container">
              <canvas id="betsDistributionCanvas"></canvas>
            </div>
          </div>
        </div>

        <!-- Recent Transactions / Activities Table -->
        <div class="card-panel">
          <div class="panel-header">
            <h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--warning)"></i> Recent Transaction Audits</h3>
            <button class="btn btn-secondary btn-sm" onclick="AdminApp.navigateTo('deposit-history')">View Full History <i class="fa-solid fa-arrow-right"></i></button>
          </div>
          <div id="dashboardRecentActivity"></div>
        </div>

        <!-- Upcoming Matches & Schedule Panel (Visible to Subadmin and Admin) -->
        <div class="card-panel" id="dashManualGamesPanel" style="margin-top:20px;">
          <div class="panel-header" style="flex-wrap:wrap;gap:10px;">
            <div>
              <h3><i class="fa-solid fa-calendar-days" style="color:var(--primary)"></i> Upcoming Match Schedule & Outcomes</h3>
              <p style="font-size:11px;color:var(--text-dim);margin-top:2px;">Scheduled upcoming fixtures (Manual friendly games and imported API games) with kickoff times, odds, and staged outcomes.</p>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="AdminApp.navigateTo('schedule')">
              <i class="fa-solid fa-calendar-days"></i> Open Match Schedule & Clock <i class="fa-solid fa-arrow-right"></i>
            </button>
          </div>
          <div class="table-responsive">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Match ID & Source</th>
                  <th>Teams & Tournament</th>
                  <th>Kickoff Date & Time</th>
                  <th>1X2 Odds</th>
                  <th>Preset Result & Goals</th>
                  <th>Status & Actions</th>
                </tr>
              </thead>
              <tbody id="dashManualGamesTableBody"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- 2. USER MANAGEMENT VIEW (Edit Balance & Password) -->
      <section id="view-users" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-users-gear" style="color:var(--primary)"></i> User Management & Account Controls</h2>
            <p>Direct administrative adjustments for wallet balance, credential resets, VIP tiers, and status control.</p>
          </div>
          <div class="view-actions">
            <button class="btn btn-primary" id="btnCreateUser" onclick="AdminApp.openCreateUserModal()"><i class="fa-solid fa-user-plus"></i> Create New User</button>
            <button class="btn btn-secondary" onclick="AdminApp.loadUsersFromDb().then(() => AdminApp.renderUsersView())"><i class="fa-solid fa-rotate"></i> Refresh</button>
            <button class="btn btn-secondary" onclick="AdminApp.showToast('Select any user below to modify balance or password.','info')"><i class="fa-solid fa-info-circle"></i> Quick Guide</button>
          </div>
        </div>

        <div class="global-filter" data-filter-bar></div>

        <!-- Subadmin Partner Referral Link Banner (Shown only to logged-in Subadmins) -->
        <div id="subadminReferralCard" class="panel" style="display:none;margin-bottom:18px;border:1px solid rgba(46,71,255,0.45);background:linear-gradient(135deg, rgba(40,28,232,0.22), rgba(46,71,255,0.12));">
          <div style="padding:16px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="min-width:220px;flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-link"></i> Partner Referral Link</span>
                <span id="subRefCodeBadge" style="font-family:monospace;font-size:11.5px;font-weight:800;color:#ffe600;background:rgba(255,230,0,0.12);border:1px solid rgba(255,230,0,0.35);padding:2px 9px;border-radius:6px;">CODE</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="subRefLinkInput" type="text" readonly value="" style="flex:1;min-width:220px;height:38px;background:var(--bg-input);border:1px solid var(--border-light);border-radius:8px;padding:0 12px;color:#fff;font-size:12.5px;font-family:monospace;" onclick="this.select();">
              </div>
              <p style="margin:6px 0 0;font-size:11.5px;color:var(--text-muted);">Share this link with players — anyone who signs up with it is automatically attributed to your account.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn btn-primary" onclick="AdminApp.copyMyReferralLink()" style="height:38px;"><i class="fa-solid fa-copy"></i> Copy Referral Link</button>
              <button type="button" class="btn btn-secondary" onclick="AdminApp.copyMyAgentCode()" style="height:38px;"><i class="fa-solid fa-hashtag"></i> Copy Code</button>
            </div>
          </div>
        </div>
        <div class="range-summary" data-summary="users"></div>

        <div class="filter-bar">
          <div class="filter-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="userSearchInput" placeholder="Search by name, email, phone..." oninput="AdminApp.renderUsersView()">
          </div>
          <select id="userKycFilter" class="filter-select" onchange="AdminApp.renderUsersView()">
            <option value="all">All KYC Statuses</option>
            <option value="pending">Pending Review (Stage 1/2/3)</option>
            <option value="verified">Fully Verified (3/3)</option>
            <option value="unverified">Unverified (0/3)</option>
          </select>
          <select id="userVipFilter" class="filter-select" onchange="AdminApp.renderUsersView()">
            <option value="all">All VIP Tiers</option>
            <option value="vip">VIP Players Only</option>
            <option value="regular">Standard Players</option>
          </select>
        </div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>User Identity</th>
                <th>Phone Number</th>
                <th>Current Balance</th>
                <th>Referral Attribution</th>
                <th>KYC Stage</th>
                <th>Status</th>
                <th>Registered Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="userTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 3. DEPOSIT REQUEST VIEW (Approving user deposit requests) -->
      <section id="view-deposit-request" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-money-bill-transfer" style="color:var(--primary)"></i> Pending Deposit Requests</h2>
            <p>Review and approve incoming player deposits. Approving immediately credits the player's wallet balance.</p>
          </div>
          <div class="view-actions">
            <button class="btn btn-secondary" onclick="AdminApp.renderDepositRequestView()"><i class="fa-solid fa-rotate"></i> Refresh Queue</button>
          </div>
        </div>

        <div class="global-filter" data-filter-bar></div>

        <!-- Subadmin Partner Referral Link Banner (Shown only to logged-in Subadmins) -->
        <div id="subadminReferralCard" class="panel" style="display:none;margin-bottom:18px;border:1px solid rgba(46,71,255,0.45);background:linear-gradient(135deg, rgba(40,28,232,0.22), rgba(46,71,255,0.12));">
          <div style="padding:16px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="min-width:220px;flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-link"></i> Partner Referral Link</span>
                <span id="subRefCodeBadge" style="font-family:monospace;font-size:11.5px;font-weight:800;color:#ffe600;background:rgba(255,230,0,0.12);border:1px solid rgba(255,230,0,0.35);padding:2px 9px;border-radius:6px;">CODE</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="subRefLinkInput" type="text" readonly value="" style="flex:1;min-width:220px;height:38px;background:var(--bg-input);border:1px solid var(--border-light);border-radius:8px;padding:0 12px;color:#fff;font-size:12.5px;font-family:monospace;" onclick="this.select();">
              </div>
              <p style="margin:6px 0 0;font-size:11.5px;color:var(--text-muted);">Share this link with players — anyone who signs up with it is automatically attributed to your account.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn btn-primary" onclick="AdminApp.copyMyReferralLink()" style="height:38px;"><i class="fa-solid fa-copy"></i> Copy Referral Link</button>
              <button type="button" class="btn btn-secondary" onclick="AdminApp.copyMyAgentCode()" style="height:38px;"><i class="fa-solid fa-hashtag"></i> Copy Code</button>
            </div>
          </div>
        </div>
        <div class="range-summary" data-summary="deposit-request"></div>

        <div class="filter-bar" style="margin-bottom:14px;">
          <div class="filter-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="depositRequestSearchInput" placeholder="Filter requests by player, ref, or ID..." oninput="AdminApp.renderDepositRequestView(true)">
          </div>
        </div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Request ID</th>
                <th>Player Details</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Transaction Ref</th>
                <th>Subadmin Source</th>
                <th>Approval Decision</th>
              </tr>
            </thead>
            <tbody id="depositRequestTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 4. DEPOSIT HISTORY VIEW (Summary cards & Daily/All Days Filters) -->
      <section id="view-deposit-history" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary)"></i> Deposit Transaction History</h2>
            <p>Complete historical ledger of all approved and declined user deposits with daily and custom time filters.</p>
          </div>
          <div class="view-actions">
            <button class="btn btn-secondary" onclick="window.print()"><i class="fa-solid fa-print"></i> Export / Print</button>
          </div>
        </div>

        <div class="global-filter" data-filter-bar></div>

        <!-- Subadmin Partner Referral Link Banner (Shown only to logged-in Subadmins) -->
        <div id="subadminReferralCard" class="panel" style="display:none;margin-bottom:18px;border:1px solid rgba(46,71,255,0.45);background:linear-gradient(135deg, rgba(40,28,232,0.22), rgba(46,71,255,0.12));">
          <div style="padding:16px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="min-width:220px;flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-link"></i> Partner Referral Link</span>
                <span id="subRefCodeBadge" style="font-family:monospace;font-size:11.5px;font-weight:800;color:#ffe600;background:rgba(255,230,0,0.12);border:1px solid rgba(255,230,0,0.35);padding:2px 9px;border-radius:6px;">CODE</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="subRefLinkInput" type="text" readonly value="" style="flex:1;min-width:220px;height:38px;background:var(--bg-input);border:1px solid var(--border-light);border-radius:8px;padding:0 12px;color:#fff;font-size:12.5px;font-family:monospace;" onclick="this.select();">
              </div>
              <p style="margin:6px 0 0;font-size:11.5px;color:var(--text-muted);">Share this link with players — anyone who signs up with it is automatically attributed to your account.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn btn-primary" onclick="AdminApp.copyMyReferralLink()" style="height:38px;"><i class="fa-solid fa-copy"></i> Copy Referral Link</button>
              <button type="button" class="btn btn-secondary" onclick="AdminApp.copyMyAgentCode()" style="height:38px;"><i class="fa-solid fa-hashtag"></i> Copy Code</button>
            </div>
          </div>
        </div>

        <!-- Summary KPI Cards (follow the subadmin + date filters above) -->
        <div class="stat-grid" style="margin-bottom:20px;">
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Total Approved Deposits</span>
              <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
            </div>
            <div class="stat-val num" id="histTotalApproved">GHS 0.00</div>
            <div class="stat-bottom"><span class="trend-note" id="histApprovedCount">0 transactions</span></div>
          </div>
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Total Declined Deposits</span>
              <div class="stat-icon red"><i class="fa-solid fa-circle-xmark"></i></div>
            </div>
            <div class="stat-val num" id="histTotalDeclined">GHS 0.00</div>
            <div class="stat-bottom"><span class="trend-note" id="histDeclinedCount">0 transactions</span></div>
          </div>
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Pending Deposits</span>
              <div class="stat-icon blue"><i class="fa-solid fa-hourglass-half"></i></div>
            </div>
            <div class="stat-val num" id="histPendingAmount">GHS 0.00</div>
            <div class="stat-bottom"><span class="trend-note" id="histPendingCount">0 transactions</span></div>
          </div>
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Total Volume</span>
              <div class="stat-icon amber"><i class="fa-solid fa-coins"></i></div>
            </div>
            <div class="stat-val num" id="histTotalVolume">GHS 0.00</div>
            <div class="stat-bottom"><span class="trend-note" id="histVolumeCount">0 transactions</span></div>
          </div>
        </div>

        <!-- Filter Controls Bar -->
        <div class="filter-bar">
          <div class="filter-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="depositHistorySearch" placeholder="Search by user, ref, id..." oninput="AdminApp.renderDepositHistoryView()">
          </div>

          <select id="depositHistoryStatusFilter" class="filter-select">
            <option value="all">All Statuses</option>
            <option value="approved">Approved Only</option>
            <option value="declined">Declined Only</option>
            <option value="pending">Pending Only</option>
          </select>
        </div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Player Details</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Transaction Ref</th>
                <th>Subadmin Source</th>
                <th>Resolution Status</th>
                <th>Date & Time</th>
              </tr>
            </thead>
            <tbody id="depositHistoryTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 5. USER PENDING STAKED BETS VIEW -->
      <section id="view-pending-bets" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-ticket" style="color:var(--primary)"></i> User Pending Staked Bets</h2>
            <p>Active bets placed by players across all sports and markets. Admin can settle slips manually or review potential returns.</p>
          </div>
        </div>

        <div class="global-filter" data-filter-bar></div>

        <!-- Subadmin Partner Referral Link Banner (Shown only to logged-in Subadmins) -->
        <div id="subadminReferralCard" class="panel" style="display:none;margin-bottom:18px;border:1px solid rgba(46,71,255,0.45);background:linear-gradient(135deg, rgba(40,28,232,0.22), rgba(46,71,255,0.12));">
          <div style="padding:16px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="min-width:220px;flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-link"></i> Partner Referral Link</span>
                <span id="subRefCodeBadge" style="font-family:monospace;font-size:11.5px;font-weight:800;color:#ffe600;background:rgba(255,230,0,0.12);border:1px solid rgba(255,230,0,0.35);padding:2px 9px;border-radius:6px;">CODE</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="subRefLinkInput" type="text" readonly value="" style="flex:1;min-width:220px;height:38px;background:var(--bg-input);border:1px solid var(--border-light);border-radius:8px;padding:0 12px;color:#fff;font-size:12.5px;font-family:monospace;" onclick="this.select();">
              </div>
              <p style="margin:6px 0 0;font-size:11.5px;color:var(--text-muted);">Share this link with players — anyone who signs up with it is automatically attributed to your account.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn btn-primary" onclick="AdminApp.copyMyReferralLink()" style="height:38px;"><i class="fa-solid fa-copy"></i> Copy Referral Link</button>
              <button type="button" class="btn btn-secondary" onclick="AdminApp.copyMyAgentCode()" style="height:38px;"><i class="fa-solid fa-hashtag"></i> Copy Code</button>
            </div>
          </div>
        </div>
        <div class="range-summary" data-summary="pending-bets"></div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Bet Slip ID</th>
                <th>Player</th>
                <th>Subadmin Source</th>
                <th>Match & Market Selection</th>
                <th>Odds</th>
                <th>Staked Amount</th>
                <th>Potential Return</th>
                <th>Manual Settle Action</th>
              </tr>
            </thead>
            <tbody id="pendingBetsTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 6. HELP LINE & SUPPORT CENTER VIEW -->
      <section id="view-support" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-headset" style="color:var(--primary)"></i> Customer Support & Help Line Console</h2>
            <p>Manage customer support tickets, answer player queries, and configure external helpline rails.</p>
          </div>
        </div>

        <div class="global-filter" data-filter-bar></div>

        <!-- Subadmin Partner Referral Link Banner (Shown only to logged-in Subadmins) -->
        <div id="subadminReferralCard" class="panel" style="display:none;margin-bottom:18px;border:1px solid rgba(46,71,255,0.45);background:linear-gradient(135deg, rgba(40,28,232,0.22), rgba(46,71,255,0.12));">
          <div style="padding:16px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="min-width:220px;flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-link"></i> Partner Referral Link</span>
                <span id="subRefCodeBadge" style="font-family:monospace;font-size:11.5px;font-weight:800;color:#ffe600;background:rgba(255,230,0,0.12);border:1px solid rgba(255,230,0,0.35);padding:2px 9px;border-radius:6px;">CODE</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="subRefLinkInput" type="text" readonly value="" style="flex:1;min-width:220px;height:38px;background:var(--bg-input);border:1px solid var(--border-light);border-radius:8px;padding:0 12px;color:#fff;font-size:12.5px;font-family:monospace;" onclick="this.select();">
              </div>
              <p style="margin:6px 0 0;font-size:11.5px;color:var(--text-muted);">Share this link with players — anyone who signs up with it is automatically attributed to your account.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn btn-primary" onclick="AdminApp.copyMyReferralLink()" style="height:38px;"><i class="fa-solid fa-copy"></i> Copy Referral Link</button>
              <button type="button" class="btn btn-secondary" onclick="AdminApp.copyMyAgentCode()" style="height:38px;"><i class="fa-solid fa-hashtag"></i> Copy Code</button>
            </div>
          </div>
        </div>
        <div class="range-summary" data-summary="support"></div>

        <!-- Hotline Configuration Bar -->
        <div class="card-panel" style="margin-bottom:20px;padding:16px 20px;">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
              <div><span style="font-size:9px;color:var(--text-dim);font-weight:700;text-transform:uppercase;">Official Hotline:</span> <b style="color:#fff;">+233 24 000 8899</b></div>
              <div><span style="font-size:9px;color:var(--text-dim);font-weight:700;text-transform:uppercase;">WhatsApp Support:</span> <b style="color:var(--primary-hover);">https://wa.me/233240008899</b></div>
              <div><span style="font-size:9px;color:var(--text-dim);font-weight:700;text-transform:uppercase;">Telegram Bot:</span> <b style="color:var(--accent);">@RovixoSupportBot</b></div>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="AdminApp.showToast('Helpline configurations are active and routing.','success')"><i class="fa-solid fa-gear"></i> Update Rails</button>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;height:520px;">
          <div class="card-panel" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
            <div style="padding:14px 18px;border-bottom:1px solid var(--border);font-weight:700;color:#fff;">
              <i class="fa-solid fa-inbox"></i> Support Inquiries
            </div>
            <div style="flex:1;overflow-y:auto;" id="supportTicketList"></div>
          </div>

          <div class="card-panel" style="padding:0;overflow:hidden;display:flex;flex-direction:column;" id="supportChatBox">
            <!-- Dynamic Active Ticket Chat rendered here -->
          </div>
        </div>
      </section>

      <!-- 7. TRAFFIC & RESOURCE GUARD MANAGEMENT VIEW -->
      <section id="view-traffic-guard" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-shield-halved" style="color:var(--warning)"></i> Traffic &amp; DDoS Protection Console</h2>
            <p>Real-time telemetry charts, volumetric DoS mitigation, bot defense &amp; active visitor control.</p>
          </div>
          <div class="view-actions">
            <button class="btn btn-secondary" onclick="AdminApp.openBlockIpModal()"><i class="fa-solid fa-ban"></i> Block IP</button>
            <button class="btn btn-danger tg-attack-btn" id="tgAttackBtn" onclick="AdminApp.toggleUnderAttack()"><i class="fa-solid fa-fire"></i> <span>Under Attack Mode</span></button>
            <button class="btn btn-secondary tg-reset-btn" onclick="AdminApp.resetGuardSessions()"><i class="fa-solid fa-rotate"></i> Reset Sessions</button>
          </div>
        </div>

        <!-- KPI cards -->
        <div class="tg-kpis">
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Platform Capacity</span>
              <div class="stat-icon amber"><i class="fa-solid fa-users"></i></div>
            </div>
            <div class="stat-val num"><span id="tgActive">0</span> <small class="tg-of">/ <span id="tgMax">50</span></small></div>
            <div class="meter-bar-track" style="margin:8px 0 6px;"><div class="meter-bar-fill green" id="tgLoadBar" style="width:0%"></div></div>
            <div class="tg-card-foot"><span id="tgLoadTxt">Load: 0%</span><span class="tg-status" id="tgStatus">GUARD ACTIVE</span></div>
          </div>
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Threats Mitigated (24H)</span>
              <div class="stat-icon red"><i class="fa-solid fa-shield-halved"></i></div>
            </div>
            <div class="stat-val num" style="color:var(--danger)" id="tgThreats">0</div>
            <div class="tg-card-foot"><span>Bot scans &amp; DoS bursts blocked</span></div>
          </div>
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Active Cooldowns</span>
              <div class="stat-icon amber"><i class="fa-solid fa-hand"></i></div>
            </div>
            <div class="stat-val num" style="color:var(--warning)" id="tgCooldowns">0</div>
            <div class="tg-card-foot"><span>IPs throttled in active cooldown</span></div>
          </div>
          <div class="stat-card">
            <div class="stat-card-top">
              <span class="stat-label">Server RAM Usage</span>
              <div class="stat-icon blue"><i class="fa-solid fa-microchip"></i></div>
            </div>
            <div class="stat-val num" style="color:var(--accent)" id="tgRam">0 MB</div>
            <div class="tg-card-foot"><span id="tgRamPeak">Peak: 0 MB</span></div>
          </div>
        </div>

        <!-- Charts -->
        <div class="tg-chart-row">
          <div class="card-panel">
            <div class="panel-header">
              <div>
                <h3><i class="fa-solid fa-chart-line" style="color:var(--warning)"></i> Real-Time Concurrency &amp; Request Velocity</h3>
                <span class="form-hint" style="margin:2px 0 0;">Live rolling time-series graph (updates every 3 seconds)</span>
              </div>
              <span class="tg-live"><i class="tg-dot"></i> Live Sync Active</span>
            </div>
            <div class="tg-chart-box"><canvas id="tgTrafficChart"></canvas></div>
          </div>
          <div class="card-panel">
            <div class="panel-header">
              <div>
                <h3><i class="fa-solid fa-gauge-high" style="color:var(--warning)"></i> Server Strength &amp; Load</h3>
                <span class="form-hint" style="margin:2px 0 0;">RAM &amp; peak resource consumption</span>
              </div>
            </div>
            <div class="tg-chart-box tg-donut-box"><canvas id="tgRamChart"></canvas></div>
            <div class="tg-card-foot" style="margin-top:10px;"><span>Software: Apache/PHP</span><span id="tgClock">Time: --:--:--</span></div>
          </div>
        </div>

        <!-- Settings -->
        <div class="card-panel" style="margin-bottom:24px;">
          <div class="panel-header">
            <h3><i class="fa-solid fa-sliders" style="color:var(--warning)"></i> Traffic Guard &amp; DDoS Mitigation Settings</h3>
          </div>
          <div class="tg-settings">
            <div class="tg-toggles">
              <label class="tg-toggle">
                <div><b>Traffic Guard Engine</b><small>Enable platform capacity &amp; queue manager</small></div>
                <input type="checkbox" id="tgEngine" style="display:none;"><div class="switch-toggle"></div>
              </label>
              <label class="tg-toggle">
                <div><b>Bad Bot &amp; Exploit Filter</b><small>Auto-block sqlmap, nikto, scrapers &amp; attack tools</small></div>
                <input type="checkbox" id="tgBotFilter" style="display:none;"><div class="switch-toggle"></div>
              </label>
              <label class="tg-toggle">
                <div><b>Request Rate Limiter</b><small>Throttle rapid reload &amp; F5 spamming</small></div>
                <input type="checkbox" id="tgRateLimiter" style="display:none;"><div class="switch-toggle"></div>
              </label>
            </div>
            <div class="tg-fields">
              <div class="form-group"><label>Max Concurrent Active Users</label><input type="number" min="1" id="tgMaxUsers" class="form-input"><span class="form-hint">Excess visitors will wait in the queue overlay.</span></div>
              <div class="form-group"><label>DoS Burst Threshold (req / 10s)</label><input type="number" min="5" id="tgBurst" class="form-input"><span class="form-hint">Requests within 10s that trigger automated instant DoS ban.</span></div>
              <div class="form-group"><label>Max Requests Per Minute (per IP)</label><input type="number" min="5" id="tgPerMin" class="form-input"><span class="form-hint">Threshold before rate-limit cooldown is triggered.</span></div>
              <div class="form-group"><label>Inactivity Timeout (seconds)</label><input type="number" min="30" id="tgInactivity" class="form-input"><span class="form-hint">Inactive sessions automatically release slot.</span></div>
              <div class="form-group"><label>Rate Limit Cooldown (seconds)</label><input type="number" min="1" id="tgCooldown" class="form-input"><span class="form-hint">Cooldown penalty duration when an IP spams requests.</span></div>
            </div>
          </div>
          <div style="display:flex;justify-content:flex-end;margin-top:6px;">
            <button class="btn btn-primary" onclick="AdminApp.saveGuardConfig()"><i class="fa-solid fa-floppy-disk"></i> Save &amp; Apply Configuration</button>
          </div>
        </div>

        <!-- Threat logs -->
        <div class="card-panel" style="margin-bottom:24px;">
          <div class="panel-header">
            <div>
              <h3><i class="fa-solid fa-shield-virus" style="color:var(--danger)"></i> Security Defense &amp; DDoS Threat Logs</h3>
              <span class="form-hint" style="margin:2px 0 0;">Automated defense incidents, bot blocks, and burst velocity triggers</span>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="AdminApp.clearThreatLogs()"><i class="fa-solid fa-eraser"></i> Clear Logs</button>
          </div>
          <div class="table-responsive tg-scroll">
            <table class="admin-table">
              <thead><tr><th>Threat Type</th><th>Attacker IP</th><th>Target URI</th><th>Details</th><th>Timestamp</th><th>Action</th></tr></thead>
              <tbody id="tgThreatBody"></tbody>
            </table>
          </div>
        </div>

        <!-- Active visitors -->
        <div class="card-panel" style="margin-bottom:24px;">
          <div class="panel-header">
            <h3><i class="fa-solid fa-users" style="color:var(--warning)"></i> Currently Active Visitors (<span id="tgVisitorCount">0</span>)</h3>
          </div>
          <div class="table-responsive tg-scroll">
            <table class="admin-table">
              <thead><tr><th>IP Address</th><th>Current Page</th><th>Device</th><th>Session</th><th>Last Active</th><th>Requests</th><th>Action</th></tr></thead>
              <tbody id="tgVisitorBody"></tbody>
            </table>
          </div>
        </div>

        <!-- Banned IPs -->
        <div class="card-panel">
          <div class="panel-header">
            <h3><i class="fa-solid fa-ban" style="color:var(--danger)"></i> Banned IP Addresses</h3>
          </div>
          <div class="table-responsive">
            <table class="admin-table">
              <thead><tr><th>IP Address</th><th>Threat Reason</th><th>Interceptions</th><th>Date</th><th>Action</th></tr></thead>
              <tbody id="guardBlockedIpTableBody"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- 8. SUBADMIN MANAGEMENT VIEW (Create/Edit, Commission, Referral Links, Member Tracking) -->
      <section id="view-subadmin" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-user-tie" style="color:var(--primary)"></i> Subadmin Management & Affiliate Portal</h2>
            <p>Create and edit subadmins. Each subadmin gets their own referral link, sees their referred members, and tracks their deposit requests approved by Main Admin.</p>
          </div>
          <div class="view-actions">
            <button class="btn btn-primary" onclick="AdminApp.openCreateSubadminModal()"><i class="fa-solid fa-user-plus"></i> Add New Subadmin</button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Color</th>
                <th>Agent Code</th>
                <th>Subadmin Identity</th>
                <th>Commission Tier</th>
                <th>Total Members</th>
                <th>Approved Deposits</th>
                <th>Referral Link</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="subadminTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 9. WITHDRAWAL REQUEST VIEW -->
      <section id="view-withdrawals" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-hand-holding-dollar" style="color:var(--primary)"></i> User Withdrawal Requests</h2>
            <p>Authorize player cashouts to Mobile Money (MTN, Telecel) and Ghanaian Commercial Banks.</p>
          </div>
        </div>

        <div class="global-filter" data-filter-bar></div>

        <!-- Subadmin Partner Referral Link Banner (Shown only to logged-in Subadmins) -->
        <div id="subadminReferralCard" class="panel" style="display:none;margin-bottom:18px;border:1px solid rgba(46,71,255,0.45);background:linear-gradient(135deg, rgba(40,28,232,0.22), rgba(46,71,255,0.12));">
          <div style="padding:16px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
            <div style="min-width:220px;flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-link"></i> Partner Referral Link</span>
                <span id="subRefCodeBadge" style="font-family:monospace;font-size:11.5px;font-weight:800;color:#ffe600;background:rgba(255,230,0,0.12);border:1px solid rgba(255,230,0,0.35);padding:2px 9px;border-radius:6px;">CODE</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="subRefLinkInput" type="text" readonly value="" style="flex:1;min-width:220px;height:38px;background:var(--bg-input);border:1px solid var(--border-light);border-radius:8px;padding:0 12px;color:#fff;font-size:12.5px;font-family:monospace;" onclick="this.select();">
              </div>
              <p style="margin:6px 0 0;font-size:11.5px;color:var(--text-muted);">Share this link with players — anyone who signs up with it is automatically attributed to your account.</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn btn-primary" onclick="AdminApp.copyMyReferralLink()" style="height:38px;"><i class="fa-solid fa-copy"></i> Copy Referral Link</button>
              <button type="button" class="btn btn-secondary" onclick="AdminApp.copyMyAgentCode()" style="height:38px;"><i class="fa-solid fa-hashtag"></i> Copy Code</button>
            </div>
          </div>
        </div>
        <div class="range-summary" data-summary="withdrawals"></div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Withdrawal ID</th>
                <th>Player Details</th>
                <th>Requested Amount</th>
                <th>Payout Rail & Account</th>
                <th>Status</th>
                <th>Request Time</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="withdrawalTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 10. TEAM MANAGEMENT VIEW (Grouped by sport type with bulk selection delete, filter pills and search) -->
      <section id="view-teams" class="page-view">
        <div class="view-header" style="flex-wrap:wrap;gap:14px;">
          <div>
            <h2><i class="fa-solid fa-shield-halved" style="color:var(--primary)"></i> Team Management & Emblem Studio</h2>
            <p>Create and register custom clubs grouped by sport type with personalized crest emblems, colors, and abbreviations. Schedule manual games directly from here.</p>
          </div>
          <div class="view-actions" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <button id="btnScheduleSelectedPair" class="btn btn-primary" style="display:none;" onclick="AdminApp.scheduleMatchFromSelectedTeams()">
              <i class="fa-solid fa-handshake"></i> Schedule Match with Selected
            </button>
            <button id="btnDeleteSelectedTeams" class="btn btn-danger" style="display:none;background:#dc2626;border-color:#dc2626;color:#fff;" onclick="AdminApp.deleteSelectedTeams()">
              <i class="fa-solid fa-trash-can"></i> Delete Selected (<span id="selectedTeamsCount">0</span>)
            </button>
            <button class="btn btn-success" id="btnTeamMgmtAutoSched" onclick="AdminApp.autoScheduleManualMatches()" style="background:#059669;border-color:#059669;color:#fff;">
              <i class="fa-solid fa-wand-magic-sparkles"></i> Auto-Schedule Manual Games (2 Days Ahead)
            </button>
            <button class="btn btn-secondary" onclick="AdminApp.openCreateManualMatchModal()">
              <i class="fa-solid fa-calendar-plus"></i> Schedule Match
            </button>
            <button class="btn btn-primary" onclick="AdminApp.openAddTeamModal()"><i class="fa-solid fa-plus"></i> Add Custom Team</button>
          </div>
        </div>

        <!-- Sport filter pills, selection toggle & search bar -->
        <div class="card-panel" style="padding:14px 18px;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between;">
          <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:#fff;background:rgba(255,255,255,0.05);padding:6px 12px;border-radius:6px;border:1px solid var(--border);user-select:none;">
              <input type="checkbox" id="selectAllTeamsCb" style="width:16px;height:16px;accent-color:var(--primary);cursor:pointer;" onchange="AdminApp.toggleSelectAllTeams(this.checked)">
              <span>Select All</span>
            </label>
            <div class="filter-pills" id="teamSportFilterPills" style="display:flex;flex-wrap:wrap;gap:8px;"></div>
          </div>
          <div style="min-width:240px;max-width:320px;flex:1;position:relative;">
            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-dim);font-size:12px;"></i>
            <input type="text" class="form-input" id="teamSearchInput" placeholder="Search team by name or code..." style="padding-left:34px;padding-top:7px;padding-bottom:7px;font-size:12px;" oninput="AdminApp.filterTeamTable(this.value)">
          </div>
        </div>

        <div id="teamCardsGrid">
          <!-- Dynamic Grouped Team Cards Rendered Here -->
        </div>
      </section>

      <!-- 11. IMPORT API MATCHES VIEW (Pull upcoming fixtures and live games from API server) -->
      <section id="view-import-api" class="page-view">
        <div class="view-header" style="flex-wrap:wrap;gap:12px;">
          <div>
            <h2><i class="fa-solid fa-cloud-arrow-down" style="color:var(--primary)"></i> API Matches & Feed Operations</h2>
            <p>Monitor live API games, upcoming API fixtures (2 days ahead), and external sports feeds. Pull 30 scheduled matches or import in-play games with 1 click.</p>
          </div>
          <div class="view-actions" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <select id="apiPresetSelect" class="form-input form-input-sm" style="width:auto;background:var(--bg-input);color:#fff;border:1px solid var(--border);padding:6px 10px;border-radius:6px;font-size:12px;">
              <option value="next_2_days" selected>Next 2 Days (30 Random Games / 15 per day)</option>
              <option value="today">Today (30 Random Games)</option>
              <option value="tomorrow">Tomorrow (30 Random Games)</option>
              <option value="next_3_days">Next 3 Days (45 Random Games / 15 per day)</option>
              <option value="next_7_days">Next 7 Days (105 Random Games / 15 per day)</option>
            </select>
            <button class="btn btn-success" id="btnPullApiSportsDirect" onclick="AdminApp.pullApiSportsGames()" style="background:#059669;border-color:#059669;color:#fff;">
              <i class="fa-solid fa-cloud-arrow-down"></i> Pull Random API Games
            </button>
            <button class="btn btn-primary" id="btnPullLiveApiDirect" onclick="AdminApp.pullLiveApiGames()">
              <i class="fa-solid fa-tower-broadcast"></i> Import Live API Games
            </button>
            <button class="btn btn-secondary" id="btnSyncApiScores" onclick="AdminApp.syncLiveApiScores()">
              <i class="fa-solid fa-rotate"></i> Sync Live Scores & Clocks
            </button>
          </div>
        </div>

        <!-- KPI Summary Cards -->
        <div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;margin-bottom:20px;">
          <div class="stat-card" style="border-left:4px solid #ef4444;">
            <div class="stat-title"><i class="fa-solid fa-tower-broadcast" style="color:#ef4444;margin-right:6px;"></i> Live API Games</div>
            <div class="stat-val" id="kpiApiLiveCnt" style="color:#ef4444;display:flex;align-items:center;gap:8px;">
              0 <span style="font-size:11px;font-weight:normal;color:var(--text-dim);">in-play</span>
            </div>
            <div class="stat-sub">Scores & clock updating in real-time</div>
          </div>
          <div class="stat-card" style="border-left:4px solid #0ea5e9;">
            <div class="stat-title"><i class="fa-solid fa-calendar-days" style="color:#0ea5e9;margin-right:6px;"></i> Upcoming API Games</div>
            <div class="stat-val" id="kpiApiUpcomingCnt" style="color:#0ea5e9;">0</div>
            <div class="stat-sub">Scheduled fixtures 2 days ahead</div>
          </div>
          <div class="stat-card" style="border-left:4px solid #10b981;">
            <div class="stat-title"><i class="fa-solid fa-database" style="color:#10b981;margin-right:6px;"></i> Total Imported Games</div>
            <div class="stat-val" id="kpiApiTotalCnt" style="color:#10b981;">0</div>
            <div class="stat-sub">Matches stored in database</div>
          </div>
          <div class="stat-card" style="border-left:4px solid #8b5cf6;">
            <div class="stat-title"><i class="fa-solid fa-server" style="color:#8b5cf6;margin-right:6px;"></i> API Provider Feed</div>
            <div class="stat-val" style="font-size:15px;color:#8b5cf6;display:flex;align-items:center;gap:6px;">
              <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#10b981;box-shadow:0 0 8px #10b981;"></span> API-Sports
            </div>
            <div class="stat-sub">v3.football.api-sports.io</div>
          </div>
        </div>

        <!-- Filter Bar & Search -->
        <div class="global-filter" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
          <div class="filter-pills" id="apiFilterPills" style="margin:0;">
            <button type="button" class="pill-btn active" id="btnApiFilterAll" onclick="AdminApp.setApiViewFilter('all', this)">All Imported API Games (<span id="pillAllApiCnt">0</span>)</button>
            <button type="button" class="pill-btn" id="btnApiFilterLive" onclick="AdminApp.setApiViewFilter('live', this)"><i class="fa-solid fa-circle" style="color:#ef4444;font-size:7px;vertical-align:middle;margin-right:4px;"></i> Live API Games (<span id="pillLiveApiCnt">0</span>)</button>
            <button type="button" class="pill-btn" id="btnApiFilterUpcoming" onclick="AdminApp.setApiViewFilter('upcoming', this)">Upcoming API Games (<span id="pillUpcomingApiCnt">0</span>)</button>
            <button type="button" class="pill-btn" id="btnApiFilterDiscover" onclick="AdminApp.setApiViewFilter('discover', this)"><i class="fa-solid fa-cloud-arrow-down" style="color:#10b981;margin-right:4px;"></i> Discover & Select Fixtures (<span id="pillDiscoverApiCnt">Explore</span>)</button>
            <button type="button" class="pill-btn" id="btnApiFilterFeed" onclick="AdminApp.setApiViewFilter('feed', this)"><i class="fa-solid fa-rss" style="margin-right:4px;"></i> Browse Live Feed</button>
          </div>
          <div style="display:flex;gap:8px;align-items:center;">
            <div class="search-box" style="position:relative;">
              <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-dim);font-size:12px;"></i>
              <input type="search" id="apiMatchSearchInput" placeholder="Search team, league or ID..." oninput="AdminApp.filterApiTable(this.value)" style="padding-left:30px;background:var(--bg-input);border:1px solid var(--border);border-radius:6px;color:#fff;font-size:12px;padding-top:6px;padding-bottom:6px;width:240px;" aria-label="Search API games">
            </div>
          </div>
        </div>

        <!-- Discovery & Selective Import Controls (Blueprint Section 3) -->
        <div id="apiDiscoveryControls" style="display:none;background:var(--bg-card);border:1px solid var(--border);border-radius:8px;padding:12px 16px;margin-bottom:16px;">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
              <div>
                <label style="font-size:11px;color:var(--text-dim);display:block;margin-bottom:3px;">Kickoff Date Preset</label>
                <select id="apiDiscoverDateSelect" class="form-input form-input-sm" style="width:auto;background:var(--bg-input);color:#fff;border:1px solid var(--border);padding:5px 8px;border-radius:6px;font-size:12px;">
                  <option value="today" selected>Today</option>
                  <option value="tomorrow">Tomorrow</option>
                  <option value="next_2_days">Next 2 Days</option>
                </select>
              </div>
              <div>
                <label style="font-size:11px;color:var(--text-dim);display:block;margin-bottom:3px;">Select League / Tournament</label>
                <select id="apiDiscoverLeagueSelect" class="form-input form-input-sm" style="width:auto;background:var(--bg-input);color:#fff;border:1px solid var(--border);padding:5px 8px;border-radius:6px;font-size:12px;">
                  <option value="0" selected>All Major Leagues</option>
                  <option value="39">Premier League (England)</option>
                  <option value="140">La Liga (Spain)</option>
                  <option value="2">UEFA Champions League</option>
                  <option value="135">Serie A (Italy)</option>
                  <option value="78">Bundesliga (Germany)</option>
                  <option value="61">Ligue 1 (France)</option>
                  <option value="253">Major League Soccer (USA)</option>
                  <option value="1">World Cup / Qualifiers</option>
                </select>
              </div>
              <div style="align-self:flex-end;">
                <button class="btn btn-primary btn-sm" id="btnFetchDiscovery" onclick="AdminApp.discoverApiMatches()">
                  <i class="fa-solid fa-magnifying-glass"></i> Discover Fixtures
                </button>
              </div>
            </div>

            <div style="display:flex;align-items:center;gap:10px;">
              <span id="lblSelectedApiCount" class="badge badge-purple" style="font-size:12px;padding:4px 10px;">Selected: 0 matches</span>
              <button class="btn btn-success" id="btnImportSelectedApi" onclick="AdminApp.importSelectedApiFixtures()" disabled style="background:#059669;border-color:#059669;color:#fff;">
                <i class="fa-solid fa-cloud-arrow-down"></i> Import Selected Matches
              </button>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Match ID</th>
                <th>Status & Clock</th>
                <th>Fixture / Score</th>
                <th>Tournament / League</th>
                <th>Kickoff Time</th>
                <th>Odds (1X2)</th>
                <th>Import Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="apiMatchesTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 12. MATCH SCHEDULE & CLOCK VIEW (Manual teams only, Unified table, Live clock controls) -->
      <section id="view-schedule" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-calendar-days" style="color:var(--primary)"></i> Match Schedule & Fixed Game Engine</h2>
            <p>Upcoming matches and fixtures (API and manual). Autonomous 2-day rolling schedule with preset outcomes and goal timings.</p>
          </div>
          <div class="view-actions" style="display:flex;gap:8px;flex-wrap:wrap;">
            <button class="btn btn-danger" id="btnDeleteSelectedSched" onclick="AdminApp.deleteSelectedScheduleMatches()" style="display:none;"><i class="fa-solid fa-trash-can"></i> Delete Selected (<span id="schedSelectedCount">0</span>)</button>
            <button class="btn btn-danger" id="btnRemoveAllSched" onclick="AdminApp.removeAllScheduledMatches()" style="background:rgba(239,68,68,0.16);border:1px solid rgba(239,68,68,0.45);color:#f87171;"><i class="fa-solid fa-broom"></i> Remove All Scheduled</button>
            <button class="btn btn-secondary" id="btnRefreshSchedule" onclick="AdminApp.refreshScheduleFromDb()"><i class="fa-solid fa-arrows-rotate"></i> Refresh Schedule</button>
            <button class="btn btn-primary" id="btnSchedTodayManual" onclick="AdminApp.scheduleTodaysManualMatches()"><i class="fa-solid fa-calendar-day"></i> Schedule Today's Manual Matches</button>
            <button class="btn btn-success" id="btnSchedTodayApi" onclick="AdminApp.scheduleTodaysApiMatches()" style="background:#059669;border-color:#059669;color:#fff;"><i class="fa-solid fa-cloud"></i> Schedule Today's API Matches</button>
            <button class="btn btn-primary" id="btnAutoSchedManual" onclick="AdminApp.autoScheduleManualMatches()"><i class="fa-solid fa-wand-magic-sparkles"></i> Auto-Schedule Manual Teams (2 Days Ahead)</button>
            <button class="btn btn-success" id="btnPullApiSports" onclick="AdminApp.pullApiSportsGames()" style="background:#059669;border-color:#059669;color:#fff;"><i class="fa-solid fa-cloud-arrow-down"></i> Pull API Games (30 Matches / 2 Days Ahead)</button>
            <button class="btn btn-secondary" id="btnGenSchedule" onclick="AdminApp.generate2DaySchedule()"><i class="fa-solid fa-rotate"></i> Global Multi-Sport Schedule</button>
            <button class="btn btn-secondary" onclick="AdminApp.openCreateManualMatchModal()"><i class="fa-solid fa-plus"></i> Single Custom Match</button>
          </div>
        </div>

        <div class="src-legend" style="margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
          <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
            <span><i class="src-swatch manual"></i> Manual Games (Club friendly games from Team Management)</span>
            <span><i class="src-swatch api"></i> API Games (Imported live sports fixtures)</span>
          </div>
          <div class="filter-pills" id="schedSourceFilterPills" style="margin:0;">
            <button class="pill-btn active" id="pillSrcAll" onclick="AdminApp.filterScheduleSource('all', this)">All Matches</button>
            <button class="pill-btn" id="pillSrcManual" onclick="AdminApp.filterScheduleSource('manual', this)"><i class="fa-solid fa-wand-magic-sparkles" style="color:#d8b4fe;"></i> Manual Games</button>
            <button class="pill-btn" id="pillSrcApi" onclick="AdminApp.filterScheduleSource('api', this)"><i class="fa-solid fa-cloud" style="color:#38bdf8;"></i> API Games</button>
          </div>
        </div>

        <div class="filter-bar" style="margin-bottom:14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
          <div class="filter-pills" id="schedSportFilterPills"></div>
          <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--text-dim);cursor:pointer;padding:4px 10px;border-radius:8px;background:rgba(255,255,255,0.04);border:1px solid var(--border);">
              <input type="checkbox" id="selectAllSchedToolbarCb" onchange="AdminApp.toggleSelectAllSchedule(this.checked)" style="width:15px;height:15px;accent-color:var(--primary);cursor:pointer;">
              <span>Select All Visible</span>
            </label>
            <input type="text" id="schedSearchInput" class="form-input form-input-sm" style="width:220px;" placeholder="Search matches or leagues..." oninput="AdminApp.filterScheduleTable(this.value)">
          </div>
        </div>

        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th style="width:38px;text-align:center;">
                  <input type="checkbox" id="selectAllSchedCb" onchange="AdminApp.toggleSelectAllSchedule(this.checked)" title="Select all visible scheduled matches" style="width:16px;height:16px;accent-color:var(--primary);cursor:pointer;">
                </th>
                <th>Source & ID</th>
                <th>Sport</th>
                <th>Match & Tournament</th>
                <th>Start Time</th>
                <th>Odds 1X2</th>
                <th>Preset Outcome</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="scheduleTableBody"></tbody>
          </table>
        </div>
      </section>

      <!-- 13. DIRECTOR GOAL TIMINGS VIEW (Stage goal times and duration for manual matches) -->
      <section id="view-director" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-clapperboard" style="color:var(--primary)"></i> Director Goal Timings Studio</h2>
            <p>Stage the exact minute of each goal, total goals, and match duration for manually created games. The simulation engine automatically triggers goals and updates scoreboards!</p>
          </div>
        </div>

        <div id="directorMatchesContainer">
          <!-- Dynamic Director Match Panels Rendered Here -->
        </div>
      </section>

      <!-- 14. EDIT ODDS & MARKETS VIEW (Smart 1X2 calculation, in-play decay, locking) -->
      <section id="view-odds" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-calculator" style="color:var(--primary)"></i> Edit Odds & Algorithmic Markets Engine</h2>
            <p>Adjust core 1X2 odds. All secondary markets (Over/Under 2.5, BTTS, Handicap) are automatically recomputed, dynamically decay in live matches, and can be locked.</p>
          </div>
          <div class="view-actions">
            <button class="btn btn-danger btn-sm" id="oddsLockButton" onclick="AdminApp.toggleOddsLock()"><i class="fa-solid fa-lock"></i> Lock Odds</button>
          </div>
        </div>

        <div class="card-panel" style="margin-bottom:20px;">
          <label class="stat-label">Select Match to Edit Markets</label>
          <select id="oddsMatchSelect" class="form-input" style="margin-top:6px;max-width:420px;"></select>
        </div>

        <div class="odds-calc-box">
          <h4 style="color:#fff;font-size:12.5px;font-family:var(--font-display);margin-bottom:6px;">Core 1X2 Match Result (Master Inputs)</h4>
          <p style="font-size:9.5px;color:var(--text-dim);">Typing in 1, X, or 2 automatically recalibrates all market probability models in real time.</p>

          <div class="odds-row">
            <div class="odd-item">
              <div class="odd-label">Home Win (1)</div>
              <input type="number" step="0.05" min="1.01" max="50" id="oddsInput1" class="odd-val-input" oninput="AdminApp.onOdds1X2Changed()">
            </div>
            <div class="odd-item">
              <div class="odd-label">Draw (X)</div>
              <input type="number" step="0.05" min="1.01" max="50" id="oddsInputX" class="odd-val-input" oninput="AdminApp.onOdds1X2Changed()">
            </div>
            <div class="odd-item">
              <div class="odd-label">Away Win (2)</div>
              <input type="number" step="0.05" min="1.01" max="50" id="oddsInput2" class="odd-val-input" oninput="AdminApp.onOdds1X2Changed()">
            </div>
          </div>
        </div>

        <div class="card-panel">
          <h4 style="color:#fff;font-size:12.5px;font-family:var(--font-display);margin-bottom:6px;">Algorithmic Auxiliary Markets (Auto-Computed)</h4>
          <p style="font-size:9.5px;color:var(--text-dim);">Derived with Poisson goal expectancy and standard 6% bookmaker margin.</p>

          <div class="odds-row">
            <div class="odd-item">
              <div class="odd-label">Over 2.5 Goals</div>
              <div class="num" style="font-size:17px;color:var(--accent);" id="calcOver25">1.95</div>
              <span class="calculated-tag">Auto-Calculated</span>
            </div>
            <div class="odd-item">
              <div class="odd-label">Under 2.5 Goals</div>
              <div class="num" style="font-size:17px;color:var(--accent);" id="calcUnder25">1.85</div>
              <span class="calculated-tag">Auto-Calculated</span>
            </div>
            <div class="odd-item">
              <div class="odd-label">BTTS Yes</div>
              <div class="num" style="font-size:17px;color:var(--primary-hover);" id="calcBttsYes">1.75</div>
              <span class="calculated-tag">Auto-Calculated</span>
            </div>
            <div class="odd-item">
              <div class="odd-label">BTTS No</div>
              <div class="num" style="font-size:17px;color:var(--primary-hover);" id="calcBttsNo">2.05</div>
              <span class="calculated-tag">Auto-Calculated</span>
            </div>
            <div class="odd-item">
              <div class="odd-label">Asian Handicap (-0.5)</div>
              <div class="num" style="font-size:17px;color:#fbbf24;" id="calcHandicap">1.90</div>
              <span class="calculated-tag">Auto-Calculated</span>
            </div>
          </div>
        </div>
      </section>

      <!-- 15. LIVE MATCHES RUNNING VIEW (Table Form with Sports Filter, Start Time, End FT, Delete) -->
      <section id="view-live" class="page-view">
        <div class="view-header">
          <div>
            <h2><i class="fa-solid fa-tower-broadcast" style="color:var(--primary)"></i> Live In-Play Command Center</h2>
            <p>Monitor and manage active running matches in real time. Adjust score, control live clocks, end matches (Full Time), or delete live matches from the database.</p>
          </div>
          <div class="view-actions" style="display:flex;gap:8px;">
            <button class="btn btn-secondary btn-sm" id="liveViewToggleBtn" onclick="AdminApp.toggleLiveViewMode()">
              <i class="fa-solid fa-table-cells-large"></i> Switch to Cards
            </button>
          </div>
        </div>

        <div class="filter-bar" style="margin-bottom:14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
          <div class="filter-pills" id="liveSportFilterPills"></div>
          <div style="display:flex;gap:8px;align-items:center;">
            <input type="text" id="liveSearchInput" class="form-input form-input-sm" style="width:220px;" placeholder="Search live matches..." oninput="AdminApp.filterLiveTable(this.value)">
          </div>
        </div>

        <div class="table-responsive" id="liveTableWrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Source & ID</th>
                <th>Sport</th>
                <th>Match & Tournament</th>
                <th>Start Time</th>
                <th>Current Score</th>
                <th>Preset Goals (Director Plan)</th>
                <th>Clock & Status</th>
                <th>Odds 1X2</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="liveTableBody"></tbody>
          </table>
        </div>

        <div id="liveMatchesBoardContainer" style="display:none;margin-top:14px;">
          <!-- Card view when toggled -->
        </div>
      </section>

      <!-- 16. PAYMENT GATEWAYS VIEW (Gateway API vs Payment Link vs Manual Mobile Money, One active while others offline) -->
      <section id="view-gateways" class="page-view">
        <div class="view-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
          <div>
            <h2><i class="fa-solid fa-credit-card" style="color:var(--primary)"></i> Payment Gateways & Deposit Methods</h2>
            <p>Toggle between automated PayPulse checkout and the Premium Multi-Step Manual Mobile Money flow (MTN MoMo &amp; Telecel Cash). Exactly one active method is served to users on deposit.</p>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button class="btn btn-secondary" onclick="AdminApp.switchActivePaymentMethod('velopay')" id="btnSwitchVelopay">
              <i class="fa-solid fa-bolt"></i> Use VeloPay
            </button>
            <button class="btn btn-secondary" onclick="AdminApp.switchActivePaymentMethod('akwapay')" id="btnSwitchAkwapay">
              <i class="fa-solid fa-bolt"></i> Use AkwaPay
            </button>
            <button class="btn btn-secondary" onclick="AdminApp.switchActivePaymentMethod('paypulse')" id="btnSwitchPaypulse">
              <i class="fa-solid fa-bolt"></i> Use PayPulse
            </button>
            <button class="btn btn-primary" onclick="AdminApp.switchActivePaymentMethod('manual-momo')" id="btnSwitchManualMomo">
              <i class="fa-solid fa-mobile-screen-button"></i> Use Manual Mobile Money
            </button>
            <button class="btn btn-secondary" onclick="AdminApp.openGatewayConfigModal('new')">
              <i class="fa-solid fa-plus"></i> Add Gateway
            </button>
          </div>
        </div>

        <div id="activeMethodBanner" style="margin-bottom:16px;padding:14px 18px;border-radius:12px;background:var(--bg-card);border:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
          <div style="font-size:12px;color:var(--text-muted);">
            <i class="fa-solid fa-circle-info" style="color:var(--primary);margin-right:6px;"></i>
            Active Deposit Experience: <b id="activeMethodLabel" style="color:#fff;">Loading...</b>
          </div>
          <a href="../deposit/admin/deposits.php" target="_blank" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Standalone Verification Queue
          </a>
        </div>

        <div class="gateway-grid" id="gatewaysGrid">
          <!-- Dynamic Gateway Cards Rendered Here -->
        </div>
      </section>

    </main>
  </div>
</div>

<!-- ================= MODALS ================= -->

<!-- 0a. Create New User Account Modal -->
<div class="modal-overlay" id="modalCreateUser">
  <div class="modal-card" style="max-width:560px;">
    <div class="modal-header">
      <h3><i class="fa-solid fa-user-plus" style="color:var(--primary)"></i> Create New User Account</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalCreateUser')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body" style="display:flex;flex-direction:column;gap:12px;">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Full Name <span style="color:var(--danger)">*</span></label>
          <input type="text" id="newUserName" class="form-input" placeholder="e.g. Samuel Kojo">
        </div>
        <div class="form-group">
          <label>Email Address <span style="color:var(--danger)">*</span></label>
          <input type="email" id="newUserEmail" class="form-input" placeholder="e.g. samuel@example.com">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Phone Number (MoMo)</label>
          <input type="text" id="newUserPhone" class="form-input" placeholder="e.g. 0241234567">
        </div>
        <div class="form-group">
          <label>Password</label>
          <div style="display:flex;gap:6px;">
            <input type="text" id="newUserPass" class="form-input" placeholder="Auto-generated if empty">
            <button type="button" class="btn btn-secondary btn-sm" onclick="AdminApp.generateNewUserPassword()" title="Generate Random Password" style="flex-shrink:0;"><i class="fa-solid fa-key"></i> Gen</button>
          </div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Initial Balance (GHS)</label>
          <input type="number" step="0.01" min="0" id="newUserBalance" class="form-input" placeholder="0.00" value="0.00">
        </div>
        <div class="form-group">
          <label>Initial Bonus (GHS)</label>
          <input type="number" step="0.01" min="0" id="newUserBonus" class="form-input" placeholder="0.00" value="0.00">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Referred By (Subadmin)</label>
          <select id="newUserSubadmin" class="form-input">
            <option value="">Direct / Organic (No Subadmin)</option>
          </select>
        </div>
        <div class="form-group">
          <label>VIP Status</label>
          <select id="newUserVip" class="form-input">
            <option value="0">Standard Player</option>
            <option value="1">VIP Player Tier</option>
          </select>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Account Status</label>
          <select id="newUserStatus" class="form-input">
            <option value="active">Active (Full Access)</option>
            <option value="suspended">Suspended</option>
            <option value="banned">Banned</option>
          </select>
        </div>
        <div class="form-group">
          <label>KYC Verification Stage</label>
          <select id="newUserKycStep" class="form-input">
            <option value="0">Stage 0 - Unverified (Default)</option>
            <option value="1">Stage 1 - Identity Verified</option>
            <option value="2">Stage 2 - Device & Integrity Verified</option>
            <option value="3">Stage 3 - Fully Verified (Withdrawals Unlocked)</option>
          </select>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalCreateUser')">Cancel</button>
      <button class="btn btn-primary" id="btnSaveCreateUser" onclick="AdminApp.saveCreateUser()"><i class="fa-solid fa-user-plus"></i> Create Account</button>
    </div>
  </div>
</div>

<!-- 0. Full Edit Player Information & Balance Modal -->
<div class="modal-overlay" id="modalEditUserFull">
  <div class="modal-card" style="max-width:560px;">
    <div class="modal-header">
      <h3><i class="fa-solid fa-user-pen" style="color:var(--primary)"></i> Edit Player & Balance</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalEditUserFull')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body" style="display:flex;flex-direction:column;gap:12px;">
      <input type="hidden" id="editFullUserId">

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Full Name / Username</label>
          <input type="text" id="editFullUserName" class="form-input" placeholder="e.g. Kwame Mensah">
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" id="editFullUserEmail" class="form-input" placeholder="e.g. kwame@example.com">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Phone Number (MoMo)</label>
          <input type="text" id="editFullUserPhone" class="form-input" placeholder="e.g. 0241234567">
        </div>
        <div class="form-group">
          <label>Account Status</label>
          <select id="editFullUserStatus" class="form-input">
            <option value="active">Active (Full Access)</option>
            <option value="suspended">Suspended (Restricted)</option>
            <option value="banned">Banned (Locked Out)</option>
          </select>
        </div>
      </div>

      <!-- Balance Adjustment Box -->
      <div style="background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:10px;padding:12px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
          <span style="font-size:11px;font-weight:700;color:var(--text);"><i class="fa-solid fa-wallet" style="color:var(--primary)"></i> Wallet Balance</span>
          <span style="font-size:12px;font-weight:700;color:var(--primary-hover);" id="editFullCurrentBal">GHS 0.00</span>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="form-group">
            <label>Action</label>
            <select id="editFullBalAction" class="form-input" onchange="AdminApp.onEditFullBalActionChanged()">
              <option value="set">Set Exact Balance</option>
              <option value="add">Add Funds (+)</option>
              <option value="deduct">Deduct Funds (-)</option>
            </select>
          </div>
          <div class="form-group">
            <label>Amount (GHS)</label>
            <input type="number" step="0.01" min="0" id="editFullBalAmount" class="form-input" placeholder="0.00">
          </div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Bonus Balance (GHS)</label>
          <input type="number" step="0.01" min="0" id="editFullUserBonus" class="form-input" placeholder="0.00">
        </div>
        <div class="form-group">
          <label>VIP Tier</label>
          <select id="editFullUserVip" class="form-input">
            <option value="0">Standard Player</option>
            <option value="1">VIP Player Tier</option>
          </select>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Referred By (Subadmin)</label>
          <select id="editFullUserSubadmin" class="form-input">
            <option value="">Direct / Organic (No Subadmin)</option>
          </select>
        </div>
        <div class="form-group">
          <label>Set New Password (optional)</label>
          <input type="password" id="editFullUserPass" class="form-input" placeholder="Leave blank to keep current">
        </div>
      </div>

      <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:12px;">
        <span style="font-size:11px;font-weight:700;color:var(--text);display:block;margin-bottom:8px;">
          <i class="fa-solid fa-shield-halved" style="color:var(--primary)"></i> Identity Verification (KYC Stages)
        </span>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="form-group">
            <label>Verification Stage (0 - 3)</label>
            <select id="editFullUserKycStep" class="form-input">
              <option value="0">Stage 0 - Not Started / Unverified</option>
              <option value="1">Stage 1 - Identity Check Approved</option>
              <option value="2">Stage 2 - Security Audit Approved</option>
              <option value="3">Stage 3 - Fully Approved (Withdrawals Unlocked)</option>
            </select>
          </div>
          <div class="form-group">
            <label>Stage Status</label>
            <select id="editFullUserKycStatus" class="form-input">
              <option value="unverified">unverified</option>
              <option value="pending_1">pending_1 (Awaiting Stage 1 Review)</option>
              <option value="verified_1">verified_1 (Stage 1 Approved)</option>
              <option value="pending_2">pending_2 (Awaiting Stage 2 Review)</option>
              <option value="verified_2">verified_2 (Stage 2 Approved)</option>
              <option value="pending_3">pending_3 (Awaiting Stage 3 Review)</option>
              <option value="verified">verified (All Stages Complete)</option>
            </select>
          </div>
        </div>
        <div class="form-group" style="margin-top:6px;">
          <label>Admin Note / Reason</label>
          <input type="text" id="editFullUserKycNotes" class="form-input" placeholder="Notes on verification approval or decline reason">
        </div>
      </div>

    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalEditUserFull')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveEditUserFull()"><i class="fa-solid fa-floppy-disk"></i> Save Changes to Database</button>
    </div>
  </div>
</div>

<!-- 1. Edit User Balance Modal -->
<div class="modal-overlay" id="modalEditBalance">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-wallet" style="color:var(--primary)"></i> Edit Player Balance</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalEditBalance')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div style="margin-bottom:14px;">
        <span style="font-size:9px;color:var(--text-dim);">Player Account:</span>
        <b style="color:#fff;display:block;font-size:12.5px;" id="editBalUserName">-</b>
        <span style="font-size:9px;color:var(--text-dim);">Current Wallet Balance:</span>
        <b style="color:var(--primary-hover);display:block;font-size:14px;" class="num" id="editBalCurrentVal">GHS 0.00</b>
      </div>

      <div class="form-group">
        <label>Adjustment Action</label>
        <select id="editBalAction" class="form-input">
          <option value="add">Add Funds (Credit Balance)</option>
          <option value="deduct">Deduct Funds (Debit Balance)</option>
          <option value="set">Set Exact Amount</option>
        </select>
      </div>

      <div class="form-group">
        <label>Amount (GHS)</label>
        <input type="number" step="1" min="1" id="editBalAmount" class="form-input" placeholder="e.g. 500">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalEditBalance')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveEditBalance()">Apply Balance Change</button>
    </div>
  </div>
</div>

<!-- 2. Change User Password Modal -->
<div class="modal-overlay" id="modalChangePassword">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-key" style="color:var(--warning)"></i> Change User Password</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalChangePassword')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div style="margin-bottom:14px;">
        <span style="font-size:9px;color:var(--text-dim);">Target Player Account:</span>
        <b style="color:#fff;display:block;font-size:11.5px;" id="changePwUserName">-</b>
      </div>
      <div class="form-group">
        <label>New Secret Password</label>
        <input type="password" id="changePwNewPass" class="form-input" placeholder="Enter at least 6 characters">
        <span class="form-hint">Immediately updates the player's SHA-256 encrypted password across the site.</span>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalChangePassword')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveChangePassword()">Update Password</button>
    </div>
  </div>
</div>

<!-- 3. Decline Deposit Reason Modal -->
<div class="modal-overlay" id="modalDeclineDeposit">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-circle-xmark" style="color:var(--danger)"></i> Decline Deposit Request</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalDeclineDeposit')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Reason for Declining</label>
        <textarea id="declineReasonInput" class="form-input" rows="3" placeholder="e.g. Invalid transaction reference or proof mismatch"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalDeclineDeposit')">Cancel</button>
      <button class="btn btn-danger" onclick="AdminApp.confirmDeclineDeposit()">Confirm Decline</button>
    </div>
  </div>
</div>

<!-- 3b. Decline Withdrawal Reason Modal -->
<div class="modal-overlay" id="modalDeclineWithdrawal">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-circle-xmark" style="color:var(--danger)"></i> Decline Withdrawal Request</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalDeclineWithdrawal')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Reason for Declining (Sent to Player & Notification)</label>
        <textarea id="declineWithdrawalReasonInput" class="form-input" rows="3" placeholder="e.g. Account name mismatch or invalid Mobile Money phone number"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalDeclineWithdrawal')">Cancel</button>
      <button class="btn btn-danger" onclick="AdminApp.confirmDeclineWithdrawal()">Confirm Decline & Refund</button>
    </div>
  </div>
</div>

<!-- 4. Block IP Modal -->
<div class="modal-overlay" id="modalBlockIp">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-ban" style="color:var(--danger)"></i> Block Malicious IP Address</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalBlockIp')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>IP Address to Jailed Block</label>
        <input type="text" id="blockIpAddress" class="form-input" placeholder="e.g. 194.26.29.112">
      </div>
      <div class="form-group">
        <label>Threat Description / Reason</label>
        <input type="text" id="blockIpReason" class="form-input" placeholder="e.g. DDoS SYN flood, SQLi payload, brute force">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalBlockIp')">Cancel</button>
      <button class="btn btn-danger" onclick="AdminApp.confirmBlockIp()">Enforce Block</button>
    </div>
  </div>
</div>

<!-- 5. Create Subadmin Modal -->
<div class="modal-overlay" id="modalCreateSubadmin">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-user-plus" style="color:var(--primary)"></i> Register Subadmin</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalCreateSubadmin')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="subadminName" class="form-input" placeholder="Alex Boateng">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" id="subadminEmail" class="form-input" placeholder="alex@agent.rovixo.com">
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="tel" id="subadminPhone" class="form-input" placeholder="+233 24 000 0000">
      </div>
      <div class="form-group">
        <label>Referral Agent Code</label>
        <input type="text" id="subadminCode" class="form-input" placeholder="SUB-ALEX">
      </div>
      <div class="form-group">
        <label>Portal Password</label>
        <input type="password" id="subadminPass" class="form-input" value="agent123" placeholder="Secret login password">
      </div>
      <div class="form-group">
        <label>Commission Share (%)</label>
        <input type="number" id="subadminCommission" class="form-input" value="15" min="1" max="50">
      </div>
      <div class="form-group">
        <label>Brand Theme Color (Custom Login & Table Row Accent)</label>
        <div style="display:flex;align-items:center;gap:12px;">
          <input type="color" id="subadminColor" value="#0284c7" style="width:48px;height:38px;border-radius:8px;cursor:pointer;background:none;border:1px solid var(--border);" oninput="document.getElementById('subadminColorCode').value=this.value">
          <input type="text" id="subadminColorCode" value="#0284c7" class="form-input" style="width:130px;font-family:monospace;" oninput="document.getElementById('subadminColor').value=this.value">
        </div>
        <div class="color-swatch-picker">
          <span style="font-size:9px;color:var(--text-dim);margin-right:4px;">Presets:</span>
          <button type="button" class="swatch-btn" style="background:#0284c7;" onclick="document.getElementById('subadminColor').value='#0284c7';document.getElementById('subadminColorCode').value='#0284c7';"></button>
          <button type="button" class="swatch-btn" style="background:#ec4899;" onclick="document.getElementById('subadminColor').value='#ec4899';document.getElementById('subadminColorCode').value='#ec4899';"></button>
          <button type="button" class="swatch-btn" style="background:#f59e0b;" onclick="document.getElementById('subadminColor').value='#f59e0b';document.getElementById('subadminColorCode').value='#f59e0b';"></button>
          <button type="button" class="swatch-btn" style="background:#10b981;" onclick="document.getElementById('subadminColor').value='#10b981';document.getElementById('subadminColorCode').value='#10b981';"></button>
          <button type="button" class="swatch-btn" style="background:#8b5cf6;" onclick="document.getElementById('subadminColor').value='#8b5cf6';document.getElementById('subadminColorCode').value='#8b5cf6';"></button>
          <button type="button" class="swatch-btn" style="background:#ef4444;" onclick="document.getElementById('subadminColor').value='#ef4444';document.getElementById('subadminColorCode').value='#ef4444';"></button>
        </div>
        <span class="form-hint">Determines their unique custom-colored login page and row background in the super admin tables.</span>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalCreateSubadmin')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveNewSubadmin()">Save Subadmin</button>
    </div>
  </div>
</div>

<!-- 5B. Edit Subadmin Modal -->
<div class="modal-overlay" id="modalEditSubadmin">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-pen" style="color:var(--accent)"></i> Edit Subadmin Settings & Color</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalEditSubadmin')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="editSubadminId">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="editSubadminName" class="form-input">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" id="editSubadminEmail" class="form-input">
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="tel" id="editSubadminPhone" class="form-input">
      </div>
      <div class="form-group">
        <label>Referral Agent Code</label>
        <input type="text" id="editSubadminCode" class="form-input" disabled style="opacity:0.7;">
      </div>
      <div class="form-group">
        <label>Portal Password</label>
        <input type="password" id="editSubadminPass" class="form-input" placeholder="Update password">
      </div>
      <div class="form-group">
        <label>Commission Share (%)</label>
        <input type="number" id="editSubadminCommission" class="form-input" min="1" max="50">
      </div>
      <div class="form-group">
        <label>Brand Theme Color</label>
        <div style="display:flex;align-items:center;gap:12px;">
          <input type="color" id="editSubadminColor" style="width:48px;height:38px;border-radius:8px;cursor:pointer;background:none;border:1px solid var(--border);" oninput="document.getElementById('editSubadminColorCode').value=this.value">
          <input type="text" id="editSubadminColorCode" class="form-input" style="width:130px;font-family:monospace;" oninput="document.getElementById('editSubadminColor').value=this.value">
        </div>
        <div class="color-swatch-picker">
          <span style="font-size:9px;color:var(--text-dim);margin-right:4px;">Presets:</span>
          <button type="button" class="swatch-btn" style="background:#0284c7;" onclick="document.getElementById('editSubadminColor').value='#0284c7';document.getElementById('editSubadminColorCode').value='#0284c7';"></button>
          <button type="button" class="swatch-btn" style="background:#ec4899;" onclick="document.getElementById('editSubadminColor').value='#ec4899';document.getElementById('editSubadminColorCode').value='#ec4899';"></button>
          <button type="button" class="swatch-btn" style="background:#f59e0b;" onclick="document.getElementById('editSubadminColor').value='#f59e0b';document.getElementById('editSubadminColorCode').value='#f59e0b';"></button>
          <button type="button" class="swatch-btn" style="background:#10b981;" onclick="document.getElementById('editSubadminColor').value='#10b981';document.getElementById('editSubadminColorCode').value='#10b981';"></button>
          <button type="button" class="swatch-btn" style="background:#8b5cf6;" onclick="document.getElementById('editSubadminColor').value='#8b5cf6';document.getElementById('editSubadminColorCode').value='#8b5cf6';"></button>
          <button type="button" class="swatch-btn" style="background:#ef4444;" onclick="document.getElementById('editSubadminColor').value='#ef4444';document.getElementById('editSubadminColorCode').value='#ef4444';"></button>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalEditSubadmin')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveEditSubadmin()">Update Subadmin</button>
    </div>
  </div>
</div>

<!-- 6. Add Custom Team Modal (with direct Emblem upload & SVG fallback builder) -->
<div class="modal-overlay" id="modalAddTeam">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-shield-halved" style="color:var(--primary)"></i> Create Custom Team & Emblem</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalAddTeam')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <!-- Live Emblem Preview (Supports uploaded image or SVG) -->
      <div style="text-align:center;padding:16px;background:var(--bg-body);border-radius:var(--radius-sm);margin-bottom:18px;">
        <span style="font-size:9px;color:var(--text-dim);font-weight:700;text-transform:uppercase;display:block;margin-bottom:8px;">Live Emblem Badge Preview</span>
        <div class="emblem-badge-wrap" id="teamEmblemPreview" style="display:inline-grid;place-items:center;min-height:56px;min-width:56px;"></div>
      </div>

      <!-- Direct Image Upload -->
      <div class="form-group" style="border:1px dashed var(--line);border-radius:8px;padding:12px;background:rgba(255,255,255,0.02);">
        <label><i class="fa-solid fa-cloud-arrow-up" style="color:var(--primary)"></i> Upload Team Emblem Image</label>
        <input type="file" id="teamEmblemFile" accept="image/*" class="form-input" style="padding:6px;" onchange="AdminApp.previewEmblemUpload(this, 'add')">
        <p style="font-size:9.5px;color:var(--text-dim);margin-top:4px;">Direct upload (PNG, JPG, WebP, SVG). Images will be automatically fitted to standard compact badge sizes across the site.</p>
      </div>

      <div class="form-group">
        <label>Team Name</label>
        <input type="text" id="teamName" class="form-input" placeholder="Kumasi Warriors" oninput="AdminApp.updateTeamEmblemPreview()">
      </div>

      <div class="form-group">
        <label>Short Abbreviation (2-4 chars)</label>
        <input type="text" id="teamShort" class="form-input" maxlength="4" placeholder="KUM" oninput="AdminApp.updateTeamEmblemPreview()">
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group">
          <label>Sport</label>
          <select id="teamSport" class="form-input" onchange="AdminApp.updateTeamEmblemPreview()">
            <option value="football">Football</option>
            <option value="basketball">Basketball</option>
            <option value="tennis">Tennis</option>
            <option value="ice-hockey">Ice Hockey</option>
            <option value="volleyball">Volleyball</option>
            <option value="baseball">Baseball</option>
            <option value="rugby">Rugby</option>
            <option value="cricket">Cricket</option>
            <option value="esports">eSports</option>
            <option value="formula-1">Formula 1</option>
          </select>
        </div>
        <div class="form-group">
          <label>Emblem Shape (Fallback)</label>
          <select id="teamShape" class="form-input" onchange="AdminApp.updateTeamEmblemPreview()">
            <option value="shield">Classic Shield</option>
            <option value="circle">Round Badge</option>
          </select>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group">
          <label>Primary Color</label>
          <input type="color" id="teamColor1" value="#0ab646" style="width:100%;height:40px;border-radius:6px;cursor:pointer;background:none;" oninput="AdminApp.updateTeamEmblemPreview()">
        </div>
        <div class="form-group">
          <label>Secondary Color</label>
          <input type="color" id="teamColor2" value="#ffffff" style="width:100%;height:40px;border-radius:6px;cursor:pointer;background:none;" oninput="AdminApp.updateTeamEmblemPreview()">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group">
          <label>Country</label>
          <input type="text" id="teamCountry" class="form-input" value="Ghana">
        </div>
        <div class="form-group">
          <label>League</label>
          <input type="text" id="teamLeague" class="form-input" value="Ghana Premier League">
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalAddTeam')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveCustomTeam()"><i class="fa-solid fa-plus"></i> Create Team</button>
    </div>
  </div>
</div>

<!-- 6b. Edit Custom Team Modal -->
<div class="modal-overlay" id="modalEditTeam">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-pen-to-square" style="color:var(--primary)"></i> Edit Team & Emblem</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalEditTeam')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="editTeamId">

      <!-- Live / Current Emblem Preview -->
      <div style="text-align:center;padding:16px;background:var(--bg-body);border-radius:var(--radius-sm);margin-bottom:18px;">
        <span style="font-size:9px;color:var(--text-dim);font-weight:700;text-transform:uppercase;display:block;margin-bottom:8px;">Current / Preview Emblem</span>
        <div class="emblem-badge-wrap" id="editTeamEmblemPreview" style="display:inline-grid;place-items:center;min-height:56px;min-width:56px;"></div>
      </div>

      <!-- Direct Image Upload to Replace Current Emblem -->
      <div class="form-group" style="border:1px dashed var(--line);border-radius:8px;padding:12px;background:rgba(255,255,255,0.02);">
        <label><i class="fa-solid fa-image" style="color:var(--primary)"></i> Upload New Emblem (Replaces Current)</label>
        <input type="file" id="editTeamEmblemFile" accept="image/*" class="form-input" style="padding:6px;" onchange="AdminApp.previewEmblemUpload(this, 'edit')">
        <p style="font-size:9.5px;color:var(--text-dim);margin-top:4px;">Upload PNG, JPG, WebP, or SVG image. Automatically fitted into site badges.</p>
      </div>

      <div class="form-group">
        <label>Team Name</label>
        <input type="text" id="editTeamName" class="form-input" placeholder="Team Name">
      </div>

      <div class="form-group">
        <label>Short Abbreviation (2-4 chars)</label>
        <input type="text" id="editTeamShort" class="form-input" maxlength="4" placeholder="KUM">
      </div>

      <div class="form-group">
        <label>Sport</label>
        <select id="editTeamSport" class="form-input">
          <option value="football">Football</option>
          <option value="basketball">Basketball</option>
          <option value="tennis">Tennis</option>
          <option value="ice-hockey">Ice Hockey</option>
          <option value="volleyball">Volleyball</option>
          <option value="baseball">Baseball</option>
          <option value="rugby">Rugby</option>
          <option value="cricket">Cricket</option>
          <option value="esports">eSports</option>
          <option value="formula-1">Formula 1</option>
        </select>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group">
          <label>Primary Color</label>
          <input type="color" id="editTeamColor1" value="#0ab646" style="width:100%;height:40px;border-radius:6px;cursor:pointer;background:none;">
        </div>
        <div class="form-group">
          <label>Secondary Color</label>
          <input type="color" id="editTeamColor2" value="#ffffff" style="width:100%;height:40px;border-radius:6px;cursor:pointer;background:none;">
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalEditTeam')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveEditedTeam()"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
    </div>
  </div>
</div>

<!-- 7. Create Manual Match Modal (Manual Teams Only) -->
<div class="modal-overlay" id="modalCreateManualMatch">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-plus" style="color:var(--primary)"></i> Create Single Custom Match</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalCreateManualMatch')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-group" style="margin-bottom:12px;">
        <label><i class="fa-solid fa-trophy" style="color:var(--primary);margin-right:6px;"></i> Sport</label>
        <select id="manualMatchSportSelect" class="form-input" onchange="AdminApp.onManualMatchSportChanged(this.value)">
        </select>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group">
          <label>Home Team (Custom)</label>
          <select id="manualMatchHomeSelect" class="form-input"></select>
        </div>
        <div class="form-group">
          <label>Away Team (Custom)</label>
          <select id="manualMatchAwaySelect" class="form-input"></select>
        </div>
      </div>

      <div class="form-group">
        <label>Tournament / League</label>
        <input type="text" id="manualMatchLeague" class="form-input" value="Friendly">
      </div>

      <div class="form-group">
        <label>Kick-off Date & Time</label>
        <input type="datetime-local" id="manualMatchKickoff" class="form-input">
      </div>

      <div class="form-group">
        <label>Match Duration (Real-time minutes per sport)</label>
        <input type="number" min="20" id="manualMatchDuration" class="form-input" value="90">
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;" id="manualMatchOddsRow">
        <div class="form-group">
          <label>Home Odd (1)</label>
          <input type="number" step="0.05" id="manualMatchOdd1" class="form-input" value="2.00">
        </div>
        <div class="form-group" id="manualMatchDrawGroup">
          <label>Draw Odd (X)</label>
          <input type="number" step="0.05" id="manualMatchOddX" class="form-input" value="3.20">
        </div>
        <div class="form-group">
          <label>Away Odd (2)</label>
          <input type="number" step="0.05" id="manualMatchOdd2" class="form-input" value="3.50">
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalCreateManualMatch')">Cancel</button>
      <button class="btn btn-primary" id="btnSaveManualMatch" onclick="AdminApp.saveManualMatch()"><i class="fa-solid fa-plus"></i> Add Match to Schedule</button>
    </div>
  </div>
</div>

<!-- 8. Stage Goal Timing Modal -->
<div class="modal-overlay" id="modalStageGoal">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-clapperboard" style="color:var(--primary)"></i> Stage Match Goal Timing</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalStageGoal')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Goal Trigger Minute (1' - 90')</label>
        <input type="number" min="1" max="90" id="goalStageMinute" class="form-input" value="25">
        <span class="form-hint">When the in-play clock hits this exact minute, the goal automatically triggers!</span>
      </div>

      <div class="form-group">
        <label>Scoring Team</label>
        <select id="goalStageTeamSelect" class="form-input"></select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalStageGoal')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveStagedGoal()">Save Staged Goal</button>
    </div>
  </div>
</div>

<!-- Director Mode (Stage match goals outcome and minute timings) -->
<div class="modal-overlay" id="modalDirector">
  <div class="modal-card" style="max-width:540px;">
    <div class="modal-header">
      <h3><i class="fa-solid fa-clapperboard" style="color:var(--primary)"></i> Director Mode &mdash; Goal Outcome &amp; Timing</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalDirector')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div style="margin-bottom:14px;background:var(--bg-body);padding:10px 14px;border-radius:var(--radius-sm);border:1px solid var(--border);">
        <div id="dirMatchTitle" style="font-weight:700;color:#fff;font-size:13.5px;"></div>
        <div id="dirMatchMeta" style="font-size:10px;color:var(--text-dim);margin-top:2px;"></div>
      </div>
      <div id="dirLockedNote" class="dir-locked" style="display:none;"><i class="fa-solid fa-lock"></i> This match has already finished or started, so goals are locked. Director Mode can only be set before kick-off.</div>

      <div style="margin-bottom:14px;">
        <label style="font-size:10px;color:var(--text-dim);font-weight:700;text-transform:uppercase;letter-spacing:0.04em;display:block;margin-bottom:6px;">Quick Outcome Presets</label>
        <div style="display:flex;flex-wrap:wrap;gap:6px;">
          <button type="button" class="btn btn-secondary btn-xs" onclick="AdminApp.dirApplyPreset('home_2_1')"><i class="fa-solid fa-trophy"></i> Home Win (2 - 1)</button>
          <button type="button" class="btn btn-secondary btn-xs" onclick="AdminApp.dirApplyPreset('draw_1_1')"><i class="fa-solid fa-handshake"></i> Draw (1 - 1)</button>
          <button type="button" class="btn btn-secondary btn-xs" onclick="AdminApp.dirApplyPreset('away_0_1')"><i class="fa-solid fa-trophy"></i> Away Win (0 - 1)</button>
          <button type="button" class="btn btn-secondary btn-xs" onclick="AdminApp.dirApplyPreset('home_3_1')"><i class="fa-solid fa-fire"></i> Home Win (3 - 1)</button>
          <button type="button" class="btn btn-secondary btn-xs" onclick="AdminApp.dirApplyPreset('draw_0_0')"><i class="fa-solid fa-shield"></i> Goalless (0 - 0)</button>
        </div>
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
        <span style="font-size:10.5px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:0.04em;">Staged Goals &amp; Minute Timings</span>
        <button type="button" class="btn btn-primary btn-xs" id="dirAddGoalBtn" onclick="AdminApp.dirAddGoal()"><i class="fa-solid fa-plus"></i> Add Goal Timing</button>
      </div>

      <div id="dirGoalRows" style="max-height:260px;overflow-y:auto;padding-right:4px;"></div>

      <div id="dirPreview" class="dir-preview" style="margin-top:14px;"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalDirector')">Close</button>
      <button class="btn btn-primary" id="dirSaveBtn" onclick="AdminApp.saveDirectorMode()"><i class="fa-solid fa-floppy-disk"></i> Save Director Plan</button>
    </div>
  </div>
</div>

<!-- Edit Kick-off -->
<div class="modal-overlay" id="modalEditKickoff">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-clock" style="color:var(--primary)"></i> Edit Kick-off</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalEditKickoff')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div id="kickMatchTitle" style="font-weight:700;color:#fff;margin-bottom:12px;"></div>
      <div class="form-group">
        <label>New kick-off date & time</label>
        <input type="datetime-local" id="kickInput" class="form-input">
      </div>
      <div class="form-group">
        <label>Minutes to be Played (Minimum 90 mins)</label>
        <input type="number" min="90" id="kickDurationInput" class="form-input" value="90">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalEditKickoff')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveEditKickoff()">Save Kick-off</button>
    </div>
  </div>
</div>

<!-- Edit 1X2 Odds -->
<div class="modal-overlay" id="modalEditOdds">
  <div class="modal-card">
    <div class="modal-header">
      <h3><i class="fa-solid fa-calculator" style="color:var(--primary)"></i> Edit Odds (1X2)</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalEditOdds')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div id="eoMatchTitle" style="font-weight:700;color:#fff;margin-bottom:12px;"></div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
        <div class="form-group"><label>Home (1)</label><input type="number" step="0.05" min="1.01" id="eoHome" class="form-input" oninput="AdminApp.previewEditOdds()"></div>
        <div class="form-group"><label>Draw (X)</label><input type="number" step="0.05" min="1.01" id="eoDraw" class="form-input" oninput="AdminApp.previewEditOdds()"></div>
        <div class="form-group"><label>Away (2)</label><input type="number" step="0.05" min="1.01" id="eoAway" class="form-input" oninput="AdminApp.previewEditOdds()"></div>
      </div>
      <div id="eoCalc" class="dir-preview" style="font-weight:400;"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalEditOdds')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveEditOdds()">Save Odds</button>
    </div>
  </div>
</div>

<!-- 9. Payment Gateway Configuration Modal -->
<div class="modal-overlay" id="modalGatewayConfig">
  <div class="modal-card" style="max-width:560px;">
    <div class="modal-header">
      <h3><i class="fa-solid fa-gear" style="color:var(--accent)"></i> Configure Payment Gateway / Deposit Rail</h3>
      <button class="modal-close-btn" onclick="AdminApp.closeModal('modalGatewayConfig')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="gwConfigId" value="">
      <input type="hidden" id="gwConfigSlug" value="">

      <div class="form-group">
        <label>Gateway / Service Name</label>
        <input type="text" id="gwConfigNameInput" class="form-input" placeholder="e.g. Manual Mobile Money (MTN & Telecel)">
      </div>

      <div class="form-group">
        <label>Rail Type</label>
        <select id="gwConfigType" class="form-input" onchange="AdminApp.onGatewayTypeChanged()" style="background:var(--bg-card);color:#fff;">
          <option value="mobile_money">Mobile Money Flow (Manual USSD / PayPulse)</option>
          <option value="payment_link">Direct Payment Link (No-Referrer Redirect / Direct Browser)</option>
          <option value="gateway_api">Direct Gateway API (Automated Webhooks)</option>
        </select>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group">
          <label>Min Deposit (GHS)</label>
          <input type="number" step="1" min="1" id="gwConfigMinDep" class="form-input" placeholder="10">
        </div>
        <div class="form-group">
          <label>Max Deposit (GHS)</label>
          <input type="number" step="1" min="1" id="gwConfigMaxDep" class="form-input" placeholder="50000">
        </div>
      </div>

      <!-- Manual Mobile Money Specific Configuration -->
      <div id="gwGroupManualMomo" style="display:none;margin:8px 0 14px;padding:12px;border-radius:10px;border:1px solid var(--border);background:rgba(16,185,129,0.06);">
        <div style="font-size:11px;font-weight:800;color:var(--primary);margin-bottom:10px;text-transform:uppercase;">
          <i class="fa-solid fa-mobile-screen-button"></i> Receiving Mobile Money Accounts &amp; USSD
        </div>

        <div style="padding:10px;border-radius:8px;border:1px solid var(--border);margin-bottom:10px;background:rgba(255,255,255,0.02);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
            <strong style="font-size:11.5px;color:#fff;">MTN Mobile Money (Ghana)</strong>
            <label style="display:inline-flex;align-items:center;gap:6px;font-size:10.5px;color:var(--text-muted);cursor:pointer;">
              <input type="checkbox" id="gwMtnEnabled" checked> Enabled
            </label>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
            <div class="form-group" style="margin-bottom:6px;">
              <label>Receiving Number</label>
              <input type="text" id="gwMtnNumber" class="form-input" placeholder="024 000 9900">
            </div>
            <div class="form-group" style="margin-bottom:6px;">
              <label>Account Name</label>
              <input type="text" id="gwMtnName" class="form-input" placeholder="ROVIXO GAMING LTD">
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label>USSD Shortcode</label>
            <input type="text" id="gwMtnUssd" class="form-input" placeholder="*170#">
          </div>
        </div>

        <div style="padding:10px;border-radius:8px;border:1px solid var(--border);background:rgba(255,255,255,0.02);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
            <strong style="font-size:11.5px;color:#fff;">Telecel Cash (Ghana)</strong>
            <label style="display:inline-flex;align-items:center;gap:6px;font-size:10.5px;color:var(--text-muted);cursor:pointer;">
              <input type="checkbox" id="gwTelecelEnabled" checked> Enabled
            </label>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
            <div class="form-group" style="margin-bottom:6px;">
              <label>Receiving Number</label>
              <input type="text" id="gwTelecelNumber" class="form-input" placeholder="020 000 8800">
            </div>
            <div class="form-group" style="margin-bottom:6px;">
              <label>Account Name</label>
              <input type="text" id="gwTelecelName" class="form-input" placeholder="ROVIXO GAMING LTD">
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label>USSD Shortcode</label>
            <input type="text" id="gwTelecelUssd" class="form-input" placeholder="*110#">
          </div>
        </div>
      </div>

      <div class="form-group" id="gwGroupPaymentUrl">
        <label>Payment Link URL / Route</label>
        <input type="text" id="gwConfigPaymentUrl" class="form-input" placeholder="deposit/ or checkout.php or https://...">
        <span style="font-size:9.5px;color:var(--text-dim);display:block;margin-top:4px;line-height:1.4;">
          <i class="fa-solid fa-shield-halved" style="color:var(--accent);"></i> Use <code>deposit/</code> for the Multi-Step Mobile Money flow, or <code>checkout.php</code> / external URL.
        </span>
      </div>

      <div class="form-group">
        <label>User Instructions / Notice</label>
        <textarea id="gwConfigInstructions" class="form-input" rows="2" placeholder="e.g. Please enter your account phone number as reference on checkout."></textarea>
      </div>

      <div id="gwGroupApiFields" style="display:none;">
        <div class="form-group">
          <label>API Key / Public Key</label>
          <input type="text" id="gwConfigApiKey" class="form-input" placeholder="pk_live_...">
        </div>

        <div class="form-group">
          <label>Secret Key / Private Key</label>
          <input type="password" id="gwConfigSecretKey" class="form-input" placeholder="sk_live_...">
        </div>

        <div class="form-group">
          <label>Webhook Endpoint URL</label>
          <input type="text" id="gwConfigWebhookUrl" class="form-input" placeholder="https://api.rovixo.com/webhook">
        </div>
      </div>

      <div class="form-group">
        <label>Platform Processing Fee (%)</label>
        <input type="number" step="0.1" id="gwConfigFee" class="form-input" placeholder="0.0">
      </div>

      <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:12px;">
        <input type="checkbox" id="gwConfigIsActive" style="width:16px;height:16px;accent-color:var(--accent);cursor:pointer;">
        <label for="gwConfigIsActive" style="margin:0;cursor:pointer;font-size:11px;color:#fff;">Set as ACTIVE live gateway (turns others offline)</label>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="AdminApp.closeModal('modalGatewayConfig')">Cancel</button>
      <button class="btn btn-primary" onclick="AdminApp.saveGatewayConfig()"><i class="fa-solid fa-floppy-disk"></i> Save to Database</button>
    </div>
  </div>
</div>

<!-- Global Toast Notification Container -->
<div id="adminToast" class="admin-toast"></div>

<!-- Core Engine Script -->
<script>
/**
 * ROVIXO BET - Advanced Admin Dashboard Core Engine
 * Full SPA controller, LocalStorage synchronization, Data persistence,
 * Algorithmic Odds Calculation, Real-time Clock & Goal Director Simulation.
 */

window.AdminApp = (function() {
  'use strict';

  function calcInPlayOdds(base1, baseX, base2, hScore, aScore, clock, duration = 90) {
    let p1 = 1 / Math.max(1.05, base1), pX = 1 / Math.max(1.05, baseX), p2 = 1 / Math.max(1.05, base2);
    const sum = p1 + pX + p2;
    p1 /= sum; pX /= sum; p2 /= sum;

    const diff = (parseInt(hScore, 10) || 0) - (parseInt(aScore, 10) || 0);
    const dur = Math.max(90, parseInt(duration, 10) || 90);
    const ft = Math.min(0.98, Math.max(0.02, clock / dur));
    const rt = 1 - ft;

    let newP1, newPX, newP2;

    if (diff > 0) {
      newP1 = Math.min(0.98, 1 - (1 - p1) * Math.pow(rt, diff * 0.75));
      newP2 = Math.max(0.01, p2 * Math.pow(rt, diff * 0.9));
      newPX = Math.max(0.01, 1 - newP1 - newP2);
    } else if (diff < 0) {
      const absDiff = -diff;
      newP2 = Math.min(0.98, 1 - (1 - p2) * Math.pow(rt, absDiff * 0.75));
      newP1 = Math.max(0.01, p1 * Math.pow(rt, absDiff * 0.9));
      newPX = Math.max(0.01, 1 - newP1 - newP2);
    } else {
      newPX = Math.min(0.96, pX + (0.92 - pX) * Math.pow(ft, 1.35));
      const rem = 1 - newPX;
      const ratio = (p1 + p2) > 0 ? (p1 / (p1 + p2)) : 0.5;
      newP1 = Math.max(0.02, rem * ratio);
      newP2 = Math.max(0.02, rem * (1 - ratio));
    }

    const o1 = Math.min(50, Math.max(1.02, parseFloat((1 / (newP1 * 1.04)).toFixed(2))));
    const oX = Math.min(50, Math.max(1.02, parseFloat((1 / (newPX * 1.04)).toFixed(2))));
    const o2 = Math.min(50, Math.max(1.02, parseFloat((1 / (newP2 * 1.04)).toFixed(2))));

    const locked = (clock >= 88) || (clock >= 85 && Math.abs(diff) >= 2);

    return { o1, oX, o2, locked };
  }


  // --- Live In-Memory Cache (Direct MySQL Connection Fallback) ---
  let cachedDbMatches = [];
  let cachedDbTeams = [];
  let teamsLogoMap = new Map();

  function updateTeamsLogoMap(teams) {
    teamsLogoMap.clear();
    (teams || []).forEach(t => {
      if (t && t.name && t.logo_url) teamsLogoMap.set(String(t.name).trim().toLowerCase(), t.logo_url);
      if (t && t.short && t.logo_url) teamsLogoMap.set(String(t.short).trim().toLowerCase(), t.logo_url);
    });
  }

  // --- Local Storage & State Management ---
  const Store = {
    get(k, d) {
      if (k === 'admin_matches') {
        if (Array.isArray(cachedDbMatches) && cachedDbMatches.length > 0) {
          return cachedDbMatches;
        }
        try {
          const v = localStorage.getItem('bs_' + k);
          if (v !== null) {
            const parsed = JSON.parse(v);
            if (Array.isArray(parsed) && parsed.length) {
              const clean = parsed.filter(m => !String(m.id).startsWith('M-MAN-') && !String(m.id).startsWith('M-API-'));
              if (clean.length > 0) return clean;
            }
          }
        } catch (e) {}
        return d;
      }
      if (k === 'admin_teams') {
        if (Array.isArray(cachedDbTeams) && cachedDbTeams.length > 0) {
          return cachedDbTeams;
        }
        try {
          const v = localStorage.getItem('bs_' + k);
          return v !== null ? JSON.parse(v) : d;
        } catch (e) {
          return d;
        }
      }
      try {
        const v = localStorage.getItem('bs_' + k);
        return v !== null ? JSON.parse(v) : d;
      } catch (e) {
        return d;
      }
    },
    set(k, v) {
      if (k === 'admin_matches' && Array.isArray(v)) {
        cachedDbMatches = v;
      }
      if (k === 'admin_teams' && Array.isArray(v)) {
        cachedDbTeams = v;
        updateTeamsLogoMap(v);
      }
      try {
        if (k === 'admin_teams' && Array.isArray(v) && v.length > 100) {
          const mini = v.slice(0, 100).map(t => ({ id: t.id, name: t.name, short: t.short, sport: t.sport, logo_url: t.logo_url }));
          localStorage.setItem('bs_' + k, JSON.stringify(mini));
        } else if (k === 'admin_matches' && Array.isArray(v) && v.length > 120) {
          const active = v.filter(m => m.status === 'live' || m.status === 'scheduled');
          const finished = v.filter(m => m.status !== 'live' && m.status !== 'scheduled');
          const mini = active.concat(finished).slice(0, 150);
          localStorage.setItem('bs_' + k, JSON.stringify(mini));
        } else {
          localStorage.setItem('bs_' + k, JSON.stringify(v));
        }
      } catch (e) {
        // Quota exceeded: in-memory state seamlessly keeps live matches available
      }
    },
    del(k) {
      if (k === 'admin_matches') cachedDbMatches = [];
      if (k === 'admin_teams') cachedDbTeams = [];
      try {
        localStorage.removeItem('bs_' + k);
      } catch (e) {}
    }
  };

  // Helper formatting functions
  const money = n => 'GHS ' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const esc = s => String(s || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const stamp = t => new Date(t || Date.now()).toLocaleString('en-GB', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
  const dateOnly = t => new Date(t || Date.now()).toISOString().split('T')[0];

  function refOfEmail(email) {
    const u = Store.get('users', {})[email];
    return u ? u.subadminRef : undefined;
  }

  function getSubadmin(code) {
    if (!code) return null;
    const subadmins = Store.get('admin_subadmins', []);
    return subadmins.find(s => s.code === code || String(s.id) === String(code) || (s.agent_code && s.agent_code === code)) || null;
  }

  function hexToRgba(hex, alpha = 0.12) {
    if (!hex) return 'transparent';
    hex = String(hex).replace('#', '');
    if (hex.length === 3) {
      hex = hex.split('').map(c => c + c).join('');
    }
    const r = parseInt(hex.substring(0, 2), 16) || 0;
    const g = parseInt(hex.substring(2, 4), 16) || 0;
    const b = parseInt(hex.substring(4, 6), 16) || 0;
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
  }

  // Cryptographic sha256 to sync with app.js
  async function sha256(str) {
    try {
      const b = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(str));
      return [...new Uint8Array(b)].map(x => x.toString(16).padStart(2, '0')).join('');
    } catch (e) {
      return 'x' + btoa(unescape(encodeURIComponent(str)));
    }
  }

  // --- Initial Mock Data Seeding ---
  async function seedInitialData() {
    // Purge legacy mock data so it never masks live database records
    let staleUsers = Store.get('users', null);
    if (staleUsers && (staleUsers['desmond@example.com'] || staleUsers['efua.asante@yahoo.com'] || staleUsers['user@rovixobet.com'])) {
      Store.del('users');
    }
    let staleSubadmins = Store.get('admin_subadmins', null);
    if (staleSubadmins && Array.isArray(staleSubadmins) && staleSubadmins.some(s => s.code === 'SUB-ALEX' || s.id === 'SUB-1')) {
      Store.del('admin_subadmins');
    }
    let staleDeposits = Store.get('admin_deposits', null);
    if (staleDeposits && Array.isArray(staleDeposits) && staleDeposits.some(d => d.id === 'DEP-9081')) {
      Store.del('admin_deposits');
    }
    let staleWithdrawals = Store.get('admin_withdrawals', null);
    if (staleWithdrawals && Array.isArray(staleWithdrawals) && staleWithdrawals.some(w => w.id === 'WTH-4011')) {
      Store.del('admin_withdrawals');
    }
    let staleBets = Store.get('admin_bets', null);
    if (staleBets && Array.isArray(staleBets) && staleBets.some(b => b.id === 'BET-70192')) {
      Store.del('admin_bets');
    }

    // Safely declare users - we rely on live MySQL database records via loadUsersFromDb()
    let users = Store.get('users', {});

    // 2. Deposit Requests & History
    if (!Store.get('admin_deposits', null)) {
      const now = Date.now();
      const H = 3600000;
      const D = 86400000;
      const deposits = [
        { id: 'DEP-9081', userEmail: 'yaw.boateng@outlook.com', userName: 'Yaw Boateng', amount: 350.00, method: 'MTN Mobile Money', ref: 'MM-881923', subadminRef: 'SUB-ALEX', status: 'pending', proof: 'Proof_Txn_881923.jpg', createdAt: now - 20 * 60000, resolvedAt: null },
        { id: 'DEP-9080', userEmail: 'kofi.appiah@gmail.com', userName: 'Kofi Appiah', amount: 150.00, method: 'Telecel Cash', ref: 'TC-440192', subadminRef: 'SUB-JESS', status: 'pending', proof: 'Proof_Txn_440192.jpg', createdAt: now - 45 * 60000, resolvedAt: null },
        { id: 'DEP-9079', userEmail: 'desmond@example.com', userName: 'Desmond Mensah', amount: 500.00, method: 'MTN Mobile Money', ref: 'MM-991204', subadminRef: 'SUB-ALEX', status: 'approved', proof: 'Verified', createdAt: now - 3 * H, resolvedAt: now - 2.5 * H },
        { id: 'DEP-9078', userEmail: 'efua.asante@yahoo.com', userName: 'Efua Asante', amount: 200.00, method: 'Paystack Card', ref: 'PST-119283', subadminRef: 'SUB-JESS', status: 'approved', proof: 'Auto-Gateway', createdAt: now - 5 * H, resolvedAt: now - 4.9 * H },
        { id: 'DEP-9077', userEmail: 'naana.osei@gmail.com', userName: 'Naana Osei', amount: 1200.00, method: 'Bank Transfer', ref: 'BNK-771928', subadminRef: 'SUB-EMMA', status: 'approved', proof: 'Receipt_Bank.pdf', createdAt: now - 1 * D, resolvedAt: now - 1 * D + H },
        { id: 'DEP-9076', userEmail: 'kwame.mensah@gmail.com', userName: 'Kwame Mensah', amount: 800.00, method: 'MTN Mobile Money', ref: 'MM-556123', subadminRef: 'SUB-ALEX', status: 'approved', proof: 'Verified', createdAt: now - 2 * D, resolvedAt: now - 2 * D + 30 * 60000 },
        { id: 'DEP-9075', userEmail: 'kofi.appiah@gmail.com', userName: 'Kofi Appiah', amount: 1000.00, method: 'Telecel Cash', ref: 'TC-110022', subadminRef: 'SUB-JESS', status: 'declined', declineReason: 'Invalid transaction reference code provided by sender', createdAt: now - 2 * D - 2 * H, resolvedAt: now - 2 * D }
      ];
      Store.set('admin_deposits', deposits);
    }

    // 3. Withdrawal Requests
    if (!Store.get('admin_withdrawals', null)) {
      const now = Date.now();
      const H = 3600000;
      const withdrawals = [
        { id: 'WTH-4011', userEmail: 'kwame.mensah@gmail.com', userName: 'Kwame Mensah', amount: 600.00, fee: 6.00, net: 594.00, method: 'MTN Mobile Money', accountNumber: '+233 20 111 2233', accountName: 'Kwame Mensah', status: 'pending', createdAt: now - 1.5 * H, resolvedAt: null },
        { id: 'WTH-4010', userEmail: 'naana.osei@gmail.com', userName: 'Naana Osei', amount: 1500.00, fee: 15.00, net: 1485.00, method: 'GCB Bank Transfer', accountNumber: '109283746192', accountName: 'Naana Osei', status: 'pending', createdAt: now - 3 * H, resolvedAt: null },
        { id: 'WTH-4009', userEmail: 'desmond@example.com', userName: 'Desmond Mensah', amount: 300.00, fee: 3.00, net: 297.00, method: 'MTN Mobile Money', accountNumber: '+233 24 000 0000', accountName: 'Desmond Mensah', status: 'approved', createdAt: now - 24 * H, resolvedAt: now - 23 * H }
      ];
      Store.set('admin_withdrawals', withdrawals);
    }

    // 4. Custom Teams (Added manually by Admin in Team Management)
    if (!Store.get('admin_teams', null)) {
      const teams = [
        { id: 'team-1', name: 'Kumasi Warriors', short: 'KUM', sport: 'football', shape: 'shield', primaryColor: '#0ab646', secondaryColor: '#ffffff', country: 'Ghana', league: 'Ghana Premier League', createdAt: Date.now() - 86400000 * 20 },
        { id: 'team-2', name: 'Accra Lions FC', short: 'ALF', sport: 'football', shape: 'shield', primaryColor: '#1e3a8a', secondaryColor: '#fbbf24', country: 'Ghana', league: 'Ghana Premier League', createdAt: Date.now() - 86400000 * 20 },
        { id: 'team-3', name: 'Tamale City Stars', short: 'TCS', sport: 'football', shape: 'shield', primaryColor: '#dc2626', secondaryColor: '#ffffff', country: 'Ghana', league: 'Division One', createdAt: Date.now() - 86400000 * 15 },
        { id: 'team-4', name: 'Cape Coast Sharks', short: 'CCS', sport: 'football', shape: 'shield', primaryColor: '#0284c7', secondaryColor: '#e0f2fe', country: 'Ghana', league: 'Division One', createdAt: Date.now() - 86400000 * 10 },
        { id: 'team-5', name: 'Spintex Knights', short: 'SPK', sport: 'basketball', shape: 'circle', primaryColor: '#7c3aed', secondaryColor: '#fbbf24', country: 'Ghana', league: 'Ghana Basketball League', createdAt: Date.now() - 86400000 * 5 }
      ];
      Store.set('admin_teams', teams);
    }

    // 5. Matches (Always pulled live from MySQL database)
    if (!Store.get('admin_matches', null)) {
      Store.set('admin_matches', []);
    }

    // 6. User Pending Staked Bets
    if (!Store.get('admin_bets', null)) {
      const bets = [
        { id: 'BET-70192', userEmail: 'desmond@example.com', userName: 'Desmond Mensah', matchId: 'M-MAN-101', matchTitle: 'Kumasi Warriors vs Accra Lions FC', selection: 'Kumasi Warriors to Win (1X2)', odds: 1.85, stake: 200.00, returnAmt: 370.00, status: 'pending', placedAt: Date.now() - 40 * 60000 },
        { id: 'BET-70193', userEmail: 'kwame.mensah@gmail.com', userName: 'Kwame Mensah', matchId: 'M-API-501', matchTitle: 'Arsenal vs Chelsea', selection: 'Over 2.5 Goals', odds: 1.70, stake: 500.00, returnAmt: 850.00, status: 'pending', placedAt: Date.now() - 60 * 60000 },
        { id: 'BET-70194', userEmail: 'efua.asante@yahoo.com', userName: 'Efua Asante', matchId: 'M-API-502', matchTitle: 'Real Madrid vs Barcelona', selection: 'Real Madrid to Win (1X2)', odds: 1.45, stake: 150.00, returnAmt: 217.50, status: 'pending', placedAt: Date.now() - 80 * 60000 },
        { id: 'BET-70195', userEmail: 'yaw.boateng@outlook.com', userName: 'Yaw Boateng', matchId: 'M-MAN-102', matchTitle: 'Tamale City Stars vs Cape Coast Sharks', selection: 'Both Teams to Score (Yes)', odds: 1.90, stake: 80.00, returnAmt: 152.00, status: 'pending', placedAt: Date.now() - 100 * 60000 }
      ];
      Store.set('admin_bets', bets);
    }

    // 7. Subadmins
    let subadmins = Store.get('admin_subadmins', null);
    if (!subadmins || !subadmins.length) {
      subadmins = [
        { id: 'SUB-1', name: 'Alex Boateng', email: 'alex.boateng@agent.rovixo.com', phone: '+233 24 555 1234', code: 'SUB-ALEX', color: '#0284c7', commissionPct: 15, pass: 'alex123', status: 'active', createdAt: Date.now() - 86400000 * 40 },
        { id: 'SUB-2', name: 'Jessica Frimpong', email: 'jessica.f@agent.rovixo.com', phone: '+233 20 666 4321', code: 'SUB-JESS', color: '#ec4899', commissionPct: 12, pass: 'jess123', status: 'active', createdAt: Date.now() - 86400000 * 25 },
        { id: 'SUB-3', name: 'Emmanuel Owusu', email: 'emma.owusu@agent.rovixo.com', phone: '+233 55 777 8899', code: 'SUB-EMMA', color: '#f59e0b', commissionPct: 15, pass: 'emma123', status: 'active', createdAt: Date.now() - 86400000 * 18 }
      ];
      Store.set('admin_subadmins', subadmins);
    } else {
      let changed = false;
      const palette = ['#0284c7', '#ec4899', '#f59e0b', '#10b981', '#8b5cf6'];
      subadmins.forEach((s, idx) => {
        if (!s.color) { s.color = palette[idx % palette.length]; changed = true; }
        if (!s.pass) { s.pass = 'agent123'; changed = true; }
      });
      if (changed) Store.set('admin_subadmins', subadmins);
    }

    // 8. Help Line / Support Tickets
    if (!Store.get('admin_tickets', null)) {
      const tickets = [
        {
          id: 'TICK-801',
          userEmail: 'desmond@example.com',
          userName: 'Desmond Mensah',
          subject: 'Deposit inquiry for MoMo transaction',
          priority: 'high',
          status: 'open',
          createdAt: Date.now() - 3600000 * 2,
          messages: [
            { sender: 'user', text: 'Hi support team, I deposited GHS 500 via MTN MoMo around 2 hours ago. Could you please confirm?', time: Date.now() - 3600000 * 2 },
            { sender: 'admin', text: 'Hello Desmond, our finance team has verified the reference MM-991204 and it has been credited to your balance.', time: Date.now() - 3600000 * 1.5 }
          ]
        },
        {
          id: 'TICK-802',
          userEmail: 'yaw.boateng@outlook.com',
          userName: 'Yaw Boateng',
          subject: 'Pending deposit assistance',
          priority: 'medium',
          status: 'open',
          createdAt: Date.now() - 3600000 * 1,
          messages: [
            { sender: 'user', text: 'Good day, my deposit of GHS 350 is still showing pending on my dashboard.', time: Date.now() - 3600000 * 1 }
          ]
        },
        {
          id: 'TICK-803',
          userEmail: 'kofi.appiah@gmail.com',
          userName: 'Kofi Appiah',
          subject: 'Question on odds calculation',
          priority: 'low',
          status: 'resolved',
          createdAt: Date.now() - 86400000,
          messages: [
            { sender: 'user', text: 'How are multi-bet accumulator odds boosted?', time: Date.now() - 86400000 },
            { sender: 'admin', text: 'Selections of 5 or more legs receive up to 150% extra accumulator boost automatically added to potential returns.', time: Date.now() - 86400000 + 3600000 }
          ]
        }
      ];
      Store.set('admin_tickets', tickets);
    }

    // 9. Traffic & DDoS Protection Console (config, sessions, threat logs are filled in by ensureGuard)
    if (!Store.get('admin_security', null)) {
      Store.set('admin_security', {
        blockedIps: [
          { ip: '194.26.29.112', reason: 'DDoS SYN Flood Probe', date: '2026-10-31 21:10', hits: 14200 },
          { ip: '45.143.201.5', reason: 'Brute force credential stuffing', date: '2026-10-31 19:40', hits: 340 },
          { ip: '185.220.101.9', reason: 'SQLi Malicious Payload in URL', date: '2026-10-31 16:15', hits: 52 }
        ]
      });
    }

    // 10. Payment Gateways (Strict Single-Active Mode)
    if (!Store.get('admin_gateways', null)) {
      const gateways = [
        {
          id: 'paystack',
          name: 'Paystack Automated Gateway',
          type: 'gateway_api',
          isActive: true, // Only this one active initially
          apiKey: 'demo_public_key',
          secretKey: 'demo_secret_key',
          merchantId: 'MCH-ROVIXO-01',
          webhookUrl: 'https://api.rovixo.com/webhooks/paystack',
          feePct: 1.5,
          currency: 'GHS',
          icon: 'credit-card',
          status: 'online'
        },
        {
          id: 'flutterwave',
          name: 'Flutterwave Multi-Rail API',
          type: 'gateway_api',
          isActive: false,
          apiKey: 'FLWPUBK-92817293847291-X',
          secretKey: 'FLWSECK-01928301928391-X',
          merchantId: 'FLW-ROVIXO-GH',
          webhookUrl: 'https://api.rovixo.com/webhooks/flutterwave',
          feePct: 1.8,
          currency: 'GHS',
          icon: 'money-bill-transfer',
          status: 'offline'
        },
        {
          id: 'momo_direct',
          name: 'MTN MoMo Direct Merchant Link',
          type: 'payment_link',
          isActive: false,
          paymentUrl: 'https://pay.momo.com/rovixo-bet-gh',
          merchantNumber: '0240009988',
          merchantName: 'ROVIXO ENTERTAINMENT GH',
          ussdCode: '*170# -> 1 -> 1 -> 0240009988',
          feePct: 0.0,
          currency: 'GHS',
          icon: 'mobile-screen-button',
          status: 'offline'
        },
        {
          id: 'crypto_gateway',
          name: 'USDT (TRC20 / Binance Pay) Gateway',
          type: 'gateway_api',
          isActive: false,
          apiKey: 'CRYPTO_LIVE_KEY_817263910',
          secretKey: 'CRYPTO_SECRET_9812738129',
          merchantId: 'BINANCE-PAY-ROVIXO',
          walletAddress: 'TYDzsHu89...TRC20Official',
          feePct: 0.5,
          currency: 'USDT',
          icon: 'coins',
          status: 'offline'
        }
      ];
      Store.set('admin_gateways', gateways);
    }
  }

  // --- Algorithmic Odds Calculation Engine ---
  // When 1X2 odds change, this automatically calculates all market odds
  function calculateMarketsFrom1X2(homeOdd, drawOdd, awayOdd) {
    const h = parseFloat(homeOdd) || 2.0;
    const d = parseFloat(drawOdd) || 3.2;
    const a = parseFloat(awayOdd) || 3.5;

    // Implied probabilities with vig
    const invH = 1 / h;
    const invD = 1 / d;
    const invA = 1 / a;
    const margin = invH + invD + invA;

    // True normalized probabilities
    const pH = invH / margin;
    const pD = invD / margin;
    const pA = invA / margin;

    // Over / Under 2.5 estimation based on goal expectancy
    const goalExpectancy = 1.3 * (pH * 1.8 + pA * 1.1) + 0.6;
    let pOver25 = Math.min(0.78, Math.max(0.35, goalExpectancy / 3.2));
    let pUnder25 = 1 - pOver25;

    // Both Teams to Score (BTTS) estimation
    let pBttsYes = Math.min(0.75, Math.max(0.38, (pH * pA * 3.4) + 0.25));
    let pBttsNo = 1 - pBttsYes;

    // Asian Handicap (-0.5 / +0.5)
    let pAhHome = pH;
    let pAhAway = 1 - pH;

    // Add 6% bookmaker margin back
    const bMargin = 1.06;
    const over25Odd = (bMargin / pOver25).toFixed(2);
    const under25Odd = (bMargin / pUnder25).toFixed(2);
    const bttsYesOdd = (bMargin / pBttsYes).toFixed(2);
    const bttsNoOdd = (bMargin / pBttsNo).toFixed(2);
    const handicapOdd = (bMargin / pAhHome).toFixed(2);

    return {
      over25: parseFloat(over25Odd),
      under25: parseFloat(under25Odd),
      bttsYes: parseFloat(bttsYesOdd),
      bttsNo: parseFloat(bttsNoOdd),
      handicap: parseFloat(handicapOdd)
    };
  }

  function getSportRealDuration(sport) {
    switch (sport) {
      case 'basketball': return 48;   // NBA: 4 x 12 min
      case 'ice-hockey': return 60;   // 3 x 20 min
      case 'rugby': return 80;        // 2 x 40 min
      case 'football': return 90;     // 2 x 45 min
      case 'formula-1': return 90;    // Standard GP
      case 'volleyball': return 105;  // 3-5 sets match
      case 'tennis': return 120;      // Best of 3 sets
      case 'esports': return 120;     // Best of 3 series
      case 'baseball': return 160;    // 9 innings standard game
      case 'cricket': return 180;     // T20 match ~3 hours
      default: return 90;
    }
  }

  // Team SVG Emblem Generator (Only for football; removed for all other sports)
  function generateTeamEmblemSvg(name, short, sport, shape, primaryColor, secondaryColor) {
    if (sport && sport !== 'football') return '';
    primaryColor = primaryColor || '#0ab646';
    secondaryColor = secondaryColor || '#ffffff';
    short = (short || name.substring(0, 3)).toUpperCase();

    const pathShape = `<path d="M32 3 57 11v19c0 15-10.5 25-25 31C17.5 55 7 45 7 30V11z" fill="${primaryColor}" stroke="rgba(255,255,255,.85)" stroke-width="2.5" stroke-linejoin="round"/>
       <path d="M32 8 52 14.5V30c0 12-8 20.5-20 26" fill="none" stroke="rgba(0,0,0,.15)" stroke-width="2"/>`;

    const fontSize = short.length > 2 ? 15 : 18;
    return `<svg class="emb" viewBox="0 0 64 64" role="img" aria-label="${esc(name)} emblem">
      ${pathShape}
      <text x="32" y="32" text-anchor="middle" dominant-baseline="central" font-family="Sora, system-ui, sans-serif" font-weight="800" font-size="${fontSize}" fill="${secondaryColor}">${esc(short)}</text>
    </svg>`;
  }

  // Toast Notification
  function showToast(message, type = 'success') {
    let t = document.getElementById('adminToast');
    if (!t) {
      t = document.createElement('div');
      t.id = 'adminToast';
      t.className = 'admin-toast';
      document.body.appendChild(t);
    }
    const icon = type === 'success' ? 'circle-check' : (type === 'error' ? 'circle-exclamation' : 'circle-info');
    t.className = `admin-toast ${type}`;
    t.innerHTML = `<i class="fa-solid fa-${icon}"></i><span>${esc(message)}</span>`;
    t.classList.add('show');
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.classList.remove('show'), 3200);
  }

  // --- Real-time Simulation Engine ---
  // Ticks every 3s: updates match clocks, checks goal director triggers, reduces odds dynamically
  let simulationTimer = null;
  let syncDbTicks = 0;
  function startSimulationEngine() {
    if (simulationTimer) clearInterval(simulationTimer);
    simulationTimer = setInterval(async () => {
      syncDbTicks++;
      if (syncDbTicks % 3 === 0) {
        await syncDbMatchesAndTeams();
        if (currentView === 'dashboard') renderDashboardView();
        else if (currentView === 'live') renderLiveMatchesView();
        else if (currentView === 'import-api') renderImportApiView();
      }
      if (syncDbTicks % 6 === 0) {
        // Heartbeat trigger for live API matches score syncing
        try { fetch('../api/matches.php?action=trigger_live_sync').catch(()=>{}); } catch(e){}
      }
      let matches = Store.get('admin_matches', []);
      let matchesChanged = false;

      matches.forEach(m => {
        // CRITICAL: Never advance clock, simulate, or overwrite API matches!
        if (m.type === 'api' || m.source === 'api') return;
        if (m.status === 'live' && m.clockRunning && m.clock < 90) {
          m.clock += 1;
          matchesChanged = true;

          // Check Director Goal Timings and auto-trigger staged goals deterministically
          if (m.director && Array.isArray(m.director.goalsStaged) && m.director.goalsStaged.length > 0) {
            let newlyFired = false;
            let stagedH = 0;
            let stagedA = 0;

            m.director.goalsStaged.forEach(stg => {
              const mn = parseInt(stg.minute, 10) || 0;
              if (mn <= m.clock) {
                if (!stg.triggered) {
                  stg.triggered = true;
                  newlyFired = true;
                  showToast(`GOAL! ${stg.team === 'home' ? m.home : m.away} scored at ${mn}'!`, 'info');
                }
                if (stg.team === 'home') stagedH++;
                else stagedA++;
              } else {
                stg.triggered = false;
              }
            });

            if (m.homeScore !== stagedH || m.awayScore !== stagedA || newlyFired) {
              m.homeScore = stagedH;
              m.awayScore = stagedA;
              fetch('../api/matches.php?action=update_match', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ match_id: m.id, score_home: m.homeScore, score_away: m.awayScore, clock: m.clock })
              }).catch(()=>{});
            }
          }

          // Dynamic in-play odds decay & locking: As time passes or goals occur, reduce odds and lock when criteria met
          if (m.odds && !m.odds.manualLock) {
            if (!m.odds._baseHome) {
              m.odds._baseHome = m.odds.home || 2.05;
              m.odds._baseDraw = m.odds.draw || 3.20;
              m.odds._baseAway = m.odds.away || 3.50;
            }
            const dyn = calcInPlayOdds(m.odds._baseHome, m.odds._baseDraw, m.odds._baseAway, m.homeScore || 0, m.awayScore || 0, m.clock, m.duration_minutes || 90);
            m.odds.home = dyn.o1;
            m.odds.draw = dyn.oX;
            m.odds.away = dyn.o2;
            m.odds.locked = dyn.locked;

            const newMarkets = calculateMarketsFrom1X2(m.odds.home, m.odds.draw, m.odds.away);
            Object.assign(m.odds, newMarkets);
          }

          // Auto-finish at 90
          if (m.clock >= 90) {
            m.status = 'finished';
            m.clockRunning = false;
            showToast(`Match Ended: ${m.home} ${m.homeScore} - ${m.awayScore} ${m.away}`, 'info');
          }
        }
      });

      if (matchesChanged) {
        Store.set('admin_matches', matches);
        // Do not auto-refresh live or schedule tables every tick to avoid disrupting the table UI
      }
    }, 4000);
  }

  // Current view tracking
  let currentView = 'dashboard';
  let activeRole = 'admin'; // 'admin' (superadmin sees everything) or the signed-in subadmin's own code
  let isSubadmin = false;   // true only for a signed-in subadmin session (view-only, scoped to own people)
  let currentAuthSub = null; // Profile of the active subadmin partner

  // Views a subadmin may open (all read-only, all strictly scoped to their own referred users)
  const SUBADMIN_VIEWS = [
    'dashboard', 'users', 'deposit-request', 'deposit-history'
  ];

  // Blocks every write action for subadmins (UI buttons are also hidden)
  function denyWrite() {
    if (!isSubadmin) return false;
    showToast('View-only access: subadmins cannot make administrative changes.', 'error');
    return true;
  }

  // ---------- Global filters: subadmin + date range (shared by every data page) ----------
  const Filters = { sub: 'all', range: 'all', from: '', to: '' };
  const DAY = 86400000;
  const startOfDay = ts => { const d = new Date(ts); d.setHours(0, 0, 0, 0); return d.getTime(); };
  const endOfDay = ts => startOfDay(ts) + DAY - 1;
  const shortDate = ts => new Date(ts).toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });

  // Supported Sports Catalog across Rovixo BET Engine
  const ADMIN_SPORTS = [
    { slug: 'all', name: 'All Sports', icon: 'border-all' },
    { slug: 'football', name: 'Football', icon: 'futbol' },
    { slug: 'basketball', name: 'Basketball', icon: 'basketball' },
    { slug: 'tennis', name: 'Tennis', icon: 'table-tennis-paddle-ball' },
    { slug: 'ice-hockey', name: 'Ice Hockey', icon: 'hockey-puck' },
    { slug: 'volleyball', name: 'Volleyball', icon: 'volleyball' },
    { slug: 'baseball', name: 'Baseball', icon: 'baseball' },
    { slug: 'rugby', name: 'Rugby', icon: 'football' },
    { slug: 'cricket', name: 'Cricket', icon: 'baseball-bat-ball' },
    { slug: 'esports', name: 'eSports', icon: 'gamepad' },
    { slug: 'formula-1', name: 'Formula 1', icon: 'flag-checkered' }
  ];

  function getSportMeta(slug) {
    const s = ADMIN_SPORTS.find(x => x.slug === slug);
    return s || { slug: slug || 'football', name: (slug ? slug.charAt(0).toUpperCase() + slug.slice(1) : 'Football'), icon: 'futbol' };
  }

  // Subadmins are locked to themselves; super admin uses the dropdown
  function effSub() { return isSubadmin ? activeRole : Filters.sub; }

  function rangeBounds(range, from, to) {
    const now = Date.now();
    switch (range) {
      case 'today': return [startOfDay(now), endOfDay(now)];
      case 'yesterday': return [startOfDay(now - DAY), endOfDay(now - DAY)];
      case '3days': return [startOfDay(now - 2 * DAY), endOfDay(now)];
      case 'tomorrow': return [startOfDay(now + DAY), endOfDay(now + DAY)];
      case 'next3': return [startOfDay(now + DAY), endOfDay(now + 3 * DAY)];
      case 'custom': {
        let f = from ? new Date(from + 'T00:00:00').getTime() : -Infinity;
        let t = to ? new Date(to + 'T23:59:59.999').getTime() : Infinity;
        if (f > t) { const x = f; f = t; t = x; }
        return [f, t];
      }
      default: return null; // 'all'
    }
  }

  function inRange(ts) {
    const b = rangeBounds(Filters.range, Filters.from, Filters.to);
    if (!b) return true;
    let numTs = typeof ts === 'number' ? ts : (new Date(ts)).getTime();
    if (isNaN(numTs)) return true;
    return numTs >= b[0] && numTs <= b[1];
  }

  function subMatches(ref) {
    const sel = effSub();
    if (sel === 'all') return true;
    if (sel === 'direct') return !ref || ref === 'direct' || ref === '0';
    if (!ref) return false;
    if (ref === sel) return true;
    const sub = getSubadmin(sel) || (isSubadmin && currentAuthSub ? currentAuthSub : null) || getSubadmin(ref);
    if (sub) {
      return String(sub.id) === String(ref) || sub.code === ref || (sub.agent_code && sub.agent_code === ref) ||
             String(sub.id) === String(sel) || sub.code === sel || (sub.agent_code && sub.agent_code === sel);
    }
    return false;
  }

  // Matches a user to a subadmin across all referral attribution dimensions
  function matchesSubadminUser(u, sel) {
    if (!u) return false;
    if (!sel) sel = effSub();
    if (sel === 'all') return true;
    if (sel === 'direct') {
      return (!u.subadminRef && !u.subadminCode && !u.referral_code_used && !u.referred_by) ||
             u.subadminRef === 'direct' || u.subadminRef === '0';
    }
    const sub = getSubadmin(sel) || (isSubadmin && currentAuthSub ? currentAuthSub : null);
    const subId = sub && sub.id ? String(sub.id) : null;
    const subCode = sub ? (sub.code || sub.agent_code) : sel;

    if (u.subadminCode && (u.subadminCode === subCode || u.subadminCode === sel)) return true;
    if (u.subadminRef && (u.subadminRef === subCode || u.subadminRef === sel || (subId && String(u.subadminRef) === subId))) return true;
    if (u.referral_code_used && (u.referral_code_used === subCode || u.referral_code_used === sel)) return true;
    if (u.referred_by && (String(u.referred_by) === sel || (subId && String(u.referred_by) === subId))) return true;

    return false;
  }

  // Matches a deposit to a subadmin, checking deposit fields and linked user
  function matchesSubadminDeposit(d, sel) {
    if (!d) return false;
    if (!sel) sel = effSub();
    if (sel === 'all') return true;
    if (sel === 'direct') {
      return (!d.subadminRef && !d.subadminCode && !d.subadmin_id) || d.subadminRef === 'direct' || d.subadminRef === '0';
    }
    const sub = getSubadmin(sel) || (isSubadmin && currentAuthSub ? currentAuthSub : null);
    const subId = sub && sub.id ? String(sub.id) : null;
    const subCode = sub ? (sub.code || sub.agent_code) : sel;

    if (d.subadminCode && (d.subadminCode === subCode || d.subadminCode === sel)) return true;
    if (d.subadminRef && (d.subadminRef === subCode || d.subadminRef === sel || (subId && String(d.subadminRef) === subId))) return true;
    if (d.subadmin_id && (String(d.subadmin_id) === sel || (subId && String(d.subadmin_id) === subId))) return true;

    // Check user of this deposit
    if (d.userEmail || d.userId) {
      const u = (cachedDbUsers || []).find(x => (d.userEmail && x.email === d.userEmail) || (d.userId && x.id === d.userId));
      if (u && matchesSubadminUser(u, sel)) return true;
    }
    return false;
  }

  function periodLabel(range, from, to) {
    const b = rangeBounds(range, from, to);
    if (!b) return 'All-Time';
    const names = { today: 'Today', yesterday: 'Yesterday', '3days': 'Last 3 Days', tomorrow: 'Tomorrow', next3: 'Next 3 Days' };
    if (range !== 'custom') return `${names[range]} (${b[0] === startOfDay(b[1]) ? shortDate(b[0]) : shortDate(b[0]) + ' – ' + shortDate(b[1])})`;
    if (!isFinite(b[0]) && !isFinite(b[1])) return 'All-Time';
    if (!isFinite(b[0])) return `Up to ${shortDate(b[1])}`;
    if (!isFinite(b[1])) return `From ${shortDate(b[0])}`;
    return `${shortDate(b[0])} – ${shortDate(b[1])}`;
  }

  // Emails of users inside the current subadmin scope (null = no scoping needed)
  function visibleEmailSet() {
    if (effSub() === 'all') return null;
    return new Set(Object.values(Store.get('users', {})).filter(u => subMatches(u.subadminRef)).map(u => u.email));
  }

  function setSummary(key, items) {
    document.querySelectorAll(`[data-summary="${key}"]`).forEach(el => {
      el.innerHTML = items.map(i => `<div class="sum-pill"><span>${i[0]}</span><b>${i[1]}</b></div>`).join('');
    });
  }

  function renderFilterBars() {
    const subs = Store.get('admin_subadmins', []);
    const presets = [['all', 'All time'], ['today', 'Today'], ['yesterday', 'Yesterday'], ['3days', 'Last 3 days'], ['custom', 'Custom']];
    let subCtl;
    if (isSubadmin) {
      const me = getSubadmin(activeRole) || currentAuthSub;
      const subName = me ? me.name : activeRole;
      const subCode = me ? (me.code || me.agent_code || activeRole) : activeRole;
      const subColor = (me && me.color) || '#0284c7';
      subCtl = `<span class="gf-locked" style="background:${hexToRgba(subColor, 0.18)};color:${subColor};border:1px solid ${hexToRgba(subColor, 0.4)};padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;"><i class="fa-solid fa-lock"></i> ${esc(subName)} (${esc(subCode)})</span>`;
    } else {
      subCtl = `<select class="filter-select" onchange="AdminApp.setSubFilter(this.value)" aria-label="Filter by subadmin">
        <option value="all" ${Filters.sub === 'all' ? 'selected' : ''}>All subadmins</option>
        ${subs.map(x => `<option value="${esc(x.code)}" ${Filters.sub === x.code ? 'selected' : ''}>${esc(x.name)} (${esc(x.code)})</option>`).join('')}
        <option value="direct" ${Filters.sub === 'direct' ? 'selected' : ''}>Direct / Organic</option>
      </select>`;
    }
    const html = `
      <div class="gf-row">
        <div class="gf-group"><i class="fa-solid fa-user-tie"></i>${subCtl}</div>
        <div class="filter-pills">
          ${presets.map(p => `<button type="button" class="filter-pill ${Filters.range === p[0] ? 'active' : ''}" onclick="AdminApp.setRangeFilter('${p[0]}')">${p[1]}</button>`).join('')}
        </div>
        ${Filters.range === 'custom' ? `
          <div class="gf-custom">
            <input type="date" value="${esc(Filters.from)}" onchange="AdminApp.setCustomRange('from', this.value)" aria-label="From date">
            <span>to</span>
            <input type="date" value="${esc(Filters.to)}" onchange="AdminApp.setCustomRange('to', this.value)" aria-label="To date">
          </div>` : ''}
        <div class="gf-showing">Showing <b>${esc(periodLabel(Filters.range, Filters.from, Filters.to))}</b></div>
      </div>`;
    document.querySelectorAll('[data-filter-bar]').forEach(el => { el.innerHTML = html; });
  }

  function refreshFilters() { renderFilterBars(); renderActiveView(); }
  function setSubFilter(v) { if (isSubadmin) return; Filters.sub = v; refreshFilters(); }
  function setRangeFilter(r) { Filters.range = r; refreshFilters(); }
  function setCustomRange(which, v) { Filters[which] = v; refreshFilters(); }
  let depositFilterStatus = 'all'; // 'all', 'approved', 'declined'

  // --- Router & Page Switching ---
  function navigateTo(viewId, ev) {
    if (ev) {
      if (typeof ev.preventDefault === 'function') ev.preventDefault();
      if (typeof ev.stopPropagation === 'function') ev.stopPropagation();
    } else if (typeof window.event !== 'undefined' && window.event) {
      try {
        if (typeof window.event.preventDefault === 'function') window.event.preventDefault();
        if (typeof window.event.stopPropagation === 'function') window.event.stopPropagation();
      } catch (e) {}
    }

    if (!viewId) viewId = 'dashboard';
    currentView = String(viewId).replace(/^#/, '').trim() || 'dashboard';

    // If subadmin attempts an unknown view, fallback gracefully
    if (isSubadmin && !SUBADMIN_VIEWS.includes(currentView)) {
      currentView = 'dashboard';
    }

    // Update nav links
    document.querySelectorAll('.sidebar-nav .nav-link').forEach(el => {
      const target = el.getAttribute('data-view');
      el.classList.toggle('active', target === currentView);
    });

    // Hide all view panels, show target
    document.querySelectorAll('.content-area .page-view').forEach(el => {
      el.classList.remove('active');
    });

    let activeEl = document.getElementById(`view-${currentView}`);
    if (!activeEl) {
      currentView = 'dashboard';
      activeEl = document.getElementById('view-dashboard');
    }
    if (activeEl) {
      activeEl.classList.add('active');
    }

    // Safely update hash without causing window jump
    if (window.location.hash !== '#' + currentView) {
      try {
        if (window.history && window.history.replaceState) {
          window.history.replaceState(null, '', '#' + currentView);
        } else {
          window.location.hash = currentView;
        }
      } catch (e) {
        window.location.hash = currentView;
      }
    }

    // Update Topbar page title
    const titleEl = document.getElementById('pageTitleText');
    const titlesMap = {
      dashboard: 'Admin Dashboard Overview',
      users: 'User Management & Balances',
      'deposit-request': 'Pending Deposit Requests',
      'deposit-history': 'Deposit Transaction History',
      'pending-bets': 'User Pending Staked Bets',
      support: 'Help Line & Support Center',
      'traffic-guard': 'Traffic & Resource Guard',
      subadmin: 'Subadmin Management & Portal',
      withdrawals: 'Withdrawal Requests',
      teams: 'Team Management & Emblem Studio',
      'import-api': 'Import API Fixtures & Matches',
      schedule: 'Match Schedule',
      director: 'Director Goal Timings',
      odds: 'Edit Odds & Smart Market Engine',
      live: 'Live Running Matches Command Board',
      gateways: 'Payment Gateways & Link Rails'
    };
    if (titleEl) titleEl.textContent = titlesMap[currentView] || 'Admin Dashboard';

    // Refresh view specific contents safely
    try {
      renderActiveView();
      if (currentView === 'dashboard' && !cachedDashboardStats) {
        syncDbMatchesAndTeams().then(() => {
          if (currentView === 'dashboard') renderDashboardView();
        });
      }
    } catch (e) {
      console.error('renderActiveView error:', e);
    }

    // Close mobile sidebar if open
    const sb = document.getElementById('sidebar');
    if (sb) sb.classList.remove('open');
  }

  function renderActiveView() {
    try {
      switch (currentView) {
        case 'dashboard': renderDashboardView(); break;
        case 'users': renderUsersView(); break;
        case 'deposit-request': renderDepositRequestView(); break;
        case 'deposit-history': renderDepositHistoryView(); break;
        case 'pending-bets': renderPendingBetsView(); break;
        case 'support': renderSupportView(); break;
        case 'traffic-guard': renderTrafficGuardView(); break;
        case 'subadmin': renderSubadminView(); break;
        case 'withdrawals': renderWithdrawalsView(); break;
        case 'teams': renderTeamsView(); break;
        case 'import-api': renderImportApiView(); break;
        case 'schedule':
          schedSourceFilter = 'all';
          schedSportFilter = 'all';
          schedSearchQuery = '';
          schedVisibleCount = Math.max(SCHED_PAGE_SIZE, 100);
          const pSrcAll = document.getElementById('pillSrcAll');
          if (pSrcAll) {
            document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
            pSrcAll.classList.add('active');
          }
          renderSchedSportFilters();
          renderScheduleView();
          refreshScheduleFromDb();
          break;
        case 'director': renderDirectorView(); break;
        case 'odds': renderOddsView(); break;
        case 'live': renderLiveMatchesView(); break;
        case 'gateways': renderGatewaysView(); break;
      }
    } catch (err) {
      console.error('Error rendering active view (' + currentView + '):', err);
    }
    try { renderFilterBars(); } catch (e) { console.error('Filter bars error:', e); }
    try { if (isSubadmin) stripWriteControls(); } catch (e) { console.error('stripWriteControls error:', e); }
    try { updateNavBadges(); } catch (e) { console.error('updateNavBadges error:', e); }
  }

  // Subadmins are view-only: remove any action button that changes data
  function stripWriteControls() {
    const sel = [
      'approveDeposit', 'openDeclineDepositModal', 'approveWithdrawal', 'openDeclineWithdrawalModal',
      'declineWithdrawal', 'confirmDeclineWithdrawal', 'settleBet', 'openEditBalanceModal', 'openEditUserFullModal', 'saveEditUserFull', 'openCreateUserModal',
      'openChangePasswordModal', 'toggleUserBan', 'toggleUserBanDb', 'approveKycStage', 'rejectKycStage',
      'startMatch', 'openDirectorForMatch', 'openEditKickoffModal', 'openEditOddsModal', 'deleteMatch',
      'pullApiSportsGames', 'autoScheduleManualMatches', 'scheduleTodaysManualMatches', 'scheduleTodaysApiMatches', 'generate2DaySchedule', 'openCreateManualMatchModal',
      'deleteSelectedTeams', 'deleteTeam', 'openAddTeamModal', 'openEditTeamModal',
      'toggleOddsLockDb', 'toggleCashoutLockDb', 'openCreateManualMatchForTeam', 'scheduleMatchFromSelectedTeams'
    ].map(fn => `[onclick*="AdminApp.${fn}"]`).join(',');
    document.querySelectorAll(sel).forEach(el => {
      const wrap = el.closest('.table-actions');
      el.remove();
      if (wrap && !wrap.children.length) wrap.innerHTML = '<span class="badge badge-purple" style="font-size:10px;"><i class="fa-solid fa-eye"></i> Preset Monitored</span>';
    });
    // Hide schedule and team management creation/edit/delete buttons for subadmin view-only mode
    document.querySelectorAll('#btnPullApiSports, #btnAutoSchedManual, #btnSchedTodayManual, #btnSchedTodayApi, #btnTeamMgmtAutoSched, #btnScheduleSelectedPair, #btnGenSchedule, #btnDeleteSelectedTeams, button[onclick*="openCreateManualMatchModal"], button[onclick*="openAddTeamModal"]').forEach(b => {
      b.style.display = 'none';
    });
  }

  // Badge updates in sidebar
  function updateNavBadges() {
    const deposits = Store.get('admin_deposits', []);
    const pendingDep = deposits.filter(d => d.status === 'pending' && matchesSubadminDeposit(d)).length;
    const depBadge = document.getElementById('badgePendingDeposits');
    if (depBadge) {
      depBadge.textContent = pendingDep;
      depBadge.style.display = pendingDep > 0 ? 'inline-block' : 'none';
    }

    const withdrawals = Store.get('admin_withdrawals', []);
    const pendingWth = withdrawals.filter(w => w.status === 'pending').length;
    const wthBadge = document.getElementById('badgePendingWithdrawals');
    if (wthBadge) {
      wthBadge.textContent = pendingWth;
      wthBadge.style.display = pendingWth > 0 ? 'inline-block' : 'none';
    }

    const matches = Store.get('admin_matches', []);
    const liveCnt = matches.filter(m => m.status === 'live').length;
    const liveBadge = document.getElementById('badgeLiveMatches');
    if (liveBadge) {
      liveBadge.textContent = liveCnt;
      liveBadge.style.display = liveCnt > 0 ? 'inline-block' : 'none';
    }

    const apiBadge = document.getElementById('badgeApiMatches');
    if (apiBadge) {
      const apiMatches = matches.filter(m => m.type === 'api');
      const liveApiCnt = apiMatches.filter(m => m.status === 'live').length;
      if (liveApiCnt > 0) {
        apiBadge.textContent = `${liveApiCnt} LIVE`;
        apiBadge.className = 'badge badge-danger';
        apiBadge.style.display = 'inline-block';
      } else if (apiMatches.length > 0) {
        apiBadge.textContent = `${apiMatches.length}`;
        apiBadge.className = 'badge badge-purple';
        apiBadge.style.display = 'inline-block';
      } else {
        apiBadge.style.display = 'none';
      }
    }

    const schedBadge = document.getElementById('badgeScheduleCount');
    if (schedBadge) {
      const allUpcoming = matches.filter(isMatchUpcoming).length;
      if (allUpcoming > 0) {
        schedBadge.textContent = `${allUpcoming}`;
        schedBadge.className = 'badge badge-purple';
        schedBadge.style.display = 'inline-block';
      } else {
        schedBadge.style.display = 'none';
      }
    }

    const tickets = Store.get('admin_tickets', []);
    const openTickets = tickets.filter(t => t.status === 'open').length;
    const tickBadge = document.getElementById('badgeOpenTickets');
    if (tickBadge) {
      tickBadge.textContent = openTickets;
      tickBadge.style.display = openTickets > 0 ? 'inline-block' : 'none';
    }
  }

  // --- View Renderers ---

  // 1. Dashboard View
  let revChart = null, betsChart = null;
  let cachedDashboardStats = null;
  let dashboardChartDays = 7;

  function setDashboardChartDays(days) {
    dashboardChartDays = Number(days) || 7;
    const p7 = document.getElementById('pillChart7');
    const p30 = document.getElementById('pillChart30');
    if (p7) p7.classList.toggle('active', dashboardChartDays === 7);
    if (p30) p30.classList.toggle('active', dashboardChartDays === 30);
    renderDashboardView();
  }

  function renderDashboardView() {
    let allUsers = Object.values(Store.get('users', {}));
    let deposits = Store.get('admin_deposits', []);
    let withdrawals = Store.get('admin_withdrawals', []);
    let bets = Store.get('admin_bets', []);
    const subadmins = Store.get('admin_subadmins', []);
    const sec = Store.get('admin_security', {});

    const isGlobal = effSub() === 'all';
    const subSel = effSub();

    // Determine subadmin-scoped users
    let scopedUsers = allUsers;
    if (!isGlobal) {
      scopedUsers = allUsers.filter(u => subMatches(u.subadminRef) || (u.subadminCode && u.subadminCode === subSel));
    }
    const scopedEmails = new Set(scopedUsers.map(u => (u.email || '').toLowerCase()));

    // Filter by date range
    const filteredUsers = scopedUsers.filter(u => inRange(u.joined));
    const filteredDeposits = deposits.filter(d => {
      const matchSub = isGlobal || subMatches(d.subadminRef) || (d.userEmail && scopedEmails.has(String(d.userEmail).toLowerCase()));
      return matchSub && inRange(d.createdAt);
    });
    const filteredWithdrawals = withdrawals.filter(w => {
      const matchSub = isGlobal || subMatches(w.subadminRef) || (w.userEmail && scopedEmails.has(String(w.userEmail).toLowerCase()));
      return matchSub && inRange(w.createdAt);
    });
    const filteredBets = bets.filter(b => {
      const matchSub = isGlobal || (b.userEmail && scopedEmails.has(String(b.userEmail).toLowerCase()));
      return matchSub && inRange(b.placedAt);
    });

    const totalApprovedDeposit = filteredDeposits.filter(d => d.status === 'approved').reduce((a, b) => a + (parseFloat(b.amount) || 0), 0);
    const totalDeclinedDeposit = filteredDeposits.filter(d => d.status === 'declined').reduce((a, b) => a + (parseFloat(b.amount) || 0), 0);
    const totalPendingDeposit = filteredDeposits.filter(d => d.status === 'pending').reduce((a, b) => a + (parseFloat(b.amount) || 0), 0);
    const totalApprovedWithdrawal = filteredWithdrawals.filter(w => w.status === 'approved' || w.status === 'completed').reduce((a, b) => a + (parseFloat(b.amount) || 0), 0);
    const pendingBetsCount = filteredBets.filter(b => b.status === 'pending').length;

    // Numbers to display: use cached live server stats when global all-time view is active, or dynamically computed values
    const useLiveStats = isGlobal && Filters.range === 'all' && cachedDashboardStats != null;
    const dispTotalUsers = useLiveStats ? (cachedDashboardStats.total_users != null ? cachedDashboardStats.total_users : filteredUsers.length) : filteredUsers.length;
    const dispActiveUsers = useLiveStats ? (cachedDashboardStats.active_users || 2) : Math.max(0, Math.round((filteredUsers.length / Math.max(1, allUsers.length)) * ((cachedDashboardStats && cachedDashboardStats.active_users) || 2)));
    const dispApprovedDeposits = useLiveStats ? (cachedDashboardStats.total_approved_deposits != null ? cachedDashboardStats.total_approved_deposits : totalApprovedDeposit) : totalApprovedDeposit;
    const dispDeclinedDeposits = useLiveStats ? (cachedDashboardStats.total_declined_deposits != null ? cachedDashboardStats.total_declined_deposits : totalDeclinedDeposit) : totalDeclinedDeposit;
    const dispPendingDepositAmt = useLiveStats ? (cachedDashboardStats.pending_deposit_amount != null ? cachedDashboardStats.pending_deposit_amount : totalPendingDeposit) : totalPendingDeposit;
    const dispApprovedWithdrawals = useLiveStats ? (cachedDashboardStats.total_withdrawals_paid != null ? cachedDashboardStats.total_withdrawals_paid : totalApprovedWithdrawal) : totalApprovedWithdrawal;
    const dispPendingBets = useLiveStats ? (cachedDashboardStats.pending_bets != null ? cachedDashboardStats.pending_bets : pendingBetsCount) : pendingBetsCount;
    const dispTotalSubadmins = isGlobal ? (cachedDashboardStats && cachedDashboardStats.total_subadmins != null ? cachedDashboardStats.total_subadmins : subadmins.length) : 1;

    // Stat cards update with proper punctuation and thousands formatting
    const elTotUsers = document.getElementById('statTotalUsers');
    if (elTotUsers) elTotUsers.textContent = Number(dispTotalUsers).toLocaleString('en-US');
    const elActUsers = document.getElementById('statActiveUsers');
    if (elActUsers) elActUsers.textContent = Number(dispActiveUsers).toLocaleString('en-US');
    const elUsersLbl = document.getElementById('statUsersLabel');
    if (elUsersLbl) elUsersLbl.textContent = Filters.range === 'all' ? 'Total Registered Users' : 'New Registered Users';
    const elTotDecl = document.getElementById('statTotalDeclined');
    if (elTotDecl) elTotDecl.textContent = money(dispDeclinedDeposits);
    const elTotPend = document.getElementById('statPendingDepositAmt');
    if (elTotPend) elTotPend.textContent = money(dispPendingDepositAmt);
    document.querySelectorAll('[data-period-note]').forEach(el => { el.textContent = periodLabel(Filters.range, Filters.from, Filters.to); });
    const elTotDep = document.getElementById('statTotalDeposits');
    if (elTotDep) elTotDep.textContent = money(dispApprovedDeposits);
    const elTotWth = document.getElementById('statTotalWithdrawals');
    if (elTotWth) elTotWth.textContent = money(dispApprovedWithdrawals);
    const elPendingBets = document.getElementById('statPendingBets');
    if (elPendingBets) elPendingBets.textContent = Number(dispPendingBets).toLocaleString('en-US');
    const elTotSub = document.getElementById('statTotalSubadmins');
    if (elTotSub) elTotSub.textContent = Number(dispTotalSubadmins).toLocaleString('en-US');

    // Charts rendering via Chart.js
    if (window.Chart) {
      const ctxRev = document.getElementById('revenueChartCanvas');
      if (ctxRev) {
        if (revChart) revChart.destroy();
        // Real daily totals for the selected range (last 7 or 30 days)
        const rb = rangeBounds(Filters.range, Filters.from, Filters.to);
        const nowTs = Date.now();
        let dEnd = startOfDay(rb && isFinite(rb[1]) ? Math.min(rb[1], nowTs + 3 * DAY) : nowTs);
        let dStart = rb && isFinite(rb[0]) ? startOfDay(rb[0]) : dEnd - (dashboardChartDays === 30 ? 29 : 6) * DAY;
        if (dEnd - dStart > 30 * DAY) dStart = dEnd - 30 * DAY;
        const dayList = [];
        for (let t = dStart; t <= dEnd; t += DAY) dayList.push(t);
        const dayLabels = dayList.map(t => shortDate(t));
        const sumByDay = (list, field, okStatus) => dayList.map(t =>
          Math.round(list.filter(x => (x.status === okStatus || (okStatus === 'approved' && x.status === 'completed')) && startOfDay(x[field]) === t).reduce((a, b) => a + (parseFloat(b.amount) || 0), 0)));
        const depSeries = sumByDay(filteredDeposits, 'createdAt', 'approved');
        const wdSeries = sumByDay(filteredWithdrawals, 'createdAt', 'approved');

        revChart = new Chart(ctxRev, {
          type: 'line',
          data: {
            labels: dayLabels,
            datasets: [
              {
                label: 'Approved Deposits (GHS)',
                data: depSeries,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.12)',
                tension: 0.35,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6
              },
              {
                label: 'Paid Withdrawals (GHS)',
                data: wdSeries,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.08)',
                tension: 0.35,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
              legend: { labels: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 11 } } },
              tooltip: {
                callbacks: {
                  label: function(c) {
                    return ` ${c.dataset.label}: GHS ${Number(c.raw || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
                  }
                }
              }
            },
            scales: {
              x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b', font: { size: 10 } } },
              y: {
                grid: { color: 'rgba(255,255,255,0.05)' },
                ticks: {
                  color: '#64748b',
                  font: { size: 10 },
                  callback: function(v) { return 'GHS ' + Number(v).toLocaleString('en-US'); }
                }
              }
            }
          }
        });
      }

      const ctxBets = document.getElementById('betsDistributionCanvas');
      if (ctxBets) {
        if (betsChart) betsChart.destroy();
        betsChart = new Chart(ctxBets, {
          type: 'doughnut',
          data: {
            labels: ['Football 1X2', 'Over / Under 2.5', 'BTTS (Both Teams To Score)', 'Basketball', 'Tennis'],
            datasets: [{
              data: [48, 22, 14, 10, 6],
              backgroundColor: ['#10b981', '#38bdf8', '#f59e0b', '#a855f7', '#64748b'],
              borderWidth: 0
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { position: 'bottom', labels: { color: '#94a3b8', boxWidth: 12, padding: 12, font: { family: 'Plus Jakarta Sans', size: 10.5 } } },
              tooltip: {
                callbacks: {
                  label: function(c) {
                    return ` ${c.label}: ${c.raw}%`;
                  }
                }
              }
            }
          }
        });
      }
    } else {
      setTimeout(() => {
        if (window.Chart && currentView === 'dashboard') renderDashboardView();
      }, 150);
    }

    // Recent activity list with Subadmin Color Accents!
    const actList = document.getElementById('dashboardRecentActivity');
    if (actList) {
      const recentDeps = filteredDeposits.slice(0, 6);
      if (!recentDeps.length) {
        actList.innerHTML = `<div style="text-align:center;padding:26px;color:var(--text-dim);font-size:11px;"><i class="fa-solid fa-receipt" style="font-size:22px;margin-bottom:8px;display:block;color:var(--text-muted)"></i>No recent transaction audits recorded for this period.</div>`;
      } else {
        actList.innerHTML = recentDeps.map(d => {
          const sub = getSubadmin(d.subadminRef);
          const subColor = sub ? sub.color : '#10b981';
          return `
            <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-bottom:1px solid var(--border);border-left:4px solid ${subColor};background:${hexToRgba(subColor, 0.08)};margin-bottom:6px;border-radius:6px;" class="subadmin-row">
              <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:36px;height:36px;border-radius:8px;background:${d.status==='approved'?'rgba(16,185,129,0.15)':'rgba(245,158,11,0.15)'};color:${d.status==='approved'?'#34d399':'#fbbf24'};display:grid;place-items:center;font-size:11px;">
                  <i class="fa-solid fa-${d.status==='approved'?'arrow-down-left':'clock'}"></i>
                </div>
                <div>
                  <div style="font-weight:600;font-size:10.5px;color:#fff">${esc(d.userName)} (${esc(d.method)})</div>
                  <div style="font-size:9px;color:var(--text-dim);display:flex;align-items:center;gap:6px;">
                    <span>${stamp(d.createdAt)} &middot; Ref: ${esc(d.ref)}</span>
                    ${sub ? `<span class="subadmin-pill" style="background:${hexToRgba(sub.color, 0.25)}; color:${sub.color}; padding:2px 8px; font-size:9px;"><span class="sub-dot" style="background:${sub.color};"></span>${esc(sub.name)} (${esc(sub.code)})</span>` : ''}
                  </div>
                </div>
              </div>
              <div style="text-align:right">
                <div class="num" style="font-size:11px;color:#fff">${money(d.amount)}</div>
                <span class="badge badge-${d.status==='approved'?'success':(d.status==='pending'?'warning':'danger')}">${d.status}</span>
              </div>
            </div>
          `;
        }).join('');
      }
    }

    // Render Upcoming Games & Outcomes on Dashboard (Visible to both Subadmin and Admin)
    const mgTbody = document.getElementById('dashManualGamesTableBody');
    if (mgTbody) {
      const allMatches = (cachedDbMatches && cachedDbMatches.length) ? cachedDbMatches : Store.get('admin_matches', []);
      const upcomingMatches = allMatches.filter(isMatchUpcoming)
        .sort((a, b) => (a.kickoffTs || 0) - (b.kickoffTs || 0));

      if (!upcomingMatches.length) {
        mgTbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:26px;color:var(--text-dim);"><i class="fa-solid fa-calendar-xmark" style="font-size:22px;margin-bottom:8px;display:block;color:var(--text-muted)"></i>No upcoming matches currently scheduled. <a href="#schedule" onclick="AdminApp.navigateTo('schedule');return false;" style="color:var(--primary);font-weight:600;margin-left:6px;">Schedule Matches</a></td></tr>`;
      } else {
        mgTbody.innerHTML = upcomingMatches.slice(0, 20).map(m => {
          const isManual = m.type === 'manual';
          const out = presetOutcome(m);
          const kd = new Date(m.kickoffTs || (m.kickoff ? String(m.kickoff).trim().replace(' ', 'T') + (String(m.kickoff).includes('Z') ? '' : 'Z') : Date.now()));
          const kDate = kd.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
          const kTime = kd.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false });
          const o = m.odds || {};
          const goalsList = (m.director && m.director.goalsStaged) || [];
          const goalsDesc = goalsList.map(g => `${g.minute}' ${g.team === 'home' ? 'H' : 'A'}`).join(', ');

          const o1 = Number(o.home || 2.00).toFixed(2);
          const oX = Number(o.draw || 3.20).toFixed(2);
          const o2 = Number(o.away || 3.50).toFixed(2);

          const statusBadge = m.status === 'live'
            ? `<span class="badge badge-danger" style="animation:pulse 1.5s infinite;"><i class="fa-solid fa-tower-broadcast"></i> LIVE ${m.clock || 0}'</span>`
            : (m.status === 'finished' ? `<span class="badge badge-gray"><i class="fa-solid fa-flag-checkered"></i> FT</span>` : `<span class="badge badge-info"><i class="fa-solid fa-calendar-days"></i> UPCOMING</span>`);

          const outcomeHtml = !isManual
            ? `<div>
                 <span class="badge badge-success" style="font-weight:700;"><i class="fa-solid fa-cloud"></i> API Managed</span>
                 <div style="font-size:9.5px;color:var(--text-dim);margin-top:2px;">Real-Time Score Feed</div>
               </div>`
            : (out.set ? `
                <div>
                  <b class="num" style="color:#5bf08c;font-size:13.5px;">${out.home} - ${out.away}</b>
                  <span class="badge badge-${out.tone}" style="font-weight:700;margin-left:6px;"><i class="fa-solid fa-flag-checkered"></i> ${out.label}</span>
                </div>
                <div style="font-size:10px;color:#cbd5e1;margin-top:3px;">
                  ${goalsList.length ? `<span style="color:#94a3b8;">⚽ Goals:</span> <b>${esc(goalsDesc)}</b>` : '<span style="color:var(--text-dim);">No goals scheduled (0-0)</span>'}
                </div>
              ` : `<span class="badge badge-gray">Not preset</span>`);

          const leagueName = isManual && (m.sport === 'football' || !m.sport) ? 'Friendly' : (m.league || 'League');

          return `
            <tr>
              <td>
                <span class="badge badge-purple" style="font-family:monospace;font-size:11px;">#${esc(m.id)}</span>
                <span class="src-tag ${isManual ? 'manual' : 'api'}" style="margin-left:4px;"><i class="fa-solid ${isManual ? 'fa-wand-magic-sparkles' : 'fa-cloud'}"></i> ${isManual ? 'Manual Game' : 'API Game'}</span>
              </td>
              <td>
                <div style="font-weight:700;color:#fff;display:flex;align-items:center;gap:4px;">
                  ${renderSmallTeamEmblem(m.home, m.home_logo)} ${esc(m.home)}
                  <span style="color:var(--text-dim);font-weight:400;font-size:11px;margin:0 4px;">vs</span>
                  ${renderSmallTeamEmblem(m.away, m.away_logo)} ${esc(m.away)}
                </div>
                <div style="font-size:10px;color:var(--text-dim);margin-top:2px;">
                  ${isManual && (m.sport === 'football' || !m.sport) ? '<span class="badge badge-purple" style="font-size:8.5px;padding:0 4px;margin-right:3px;">Friendly</span>' : ''}
                  ${esc(leagueName)}
                </div>
              </td>
              <td>
                <div style="font-weight:700;color:var(--accent);"><i class="fa-regular fa-clock"></i> ${kTime} GMT</div>
                <div style="font-size:11px;color:#fff;">${kDate}</div>
                <div style="font-size:9.5px;color:var(--text-dim);">${esc(relativeKick(m.kickoffTs, m.status))}</div>
              </td>
              <td>
                <div class="odds-1x2" style="font-size:11px;">
                  <span><i>1</i><b class="num">${o1}</b></span>
                  <span><i>X</i><b class="num">${oX}</b></span>
                  <span><i>2</i><b class="num">${o2}</b></span>
                </div>
              </td>
              <td>${outcomeHtml}</td>
              <td>
                <div style="display:flex;align-items:center;gap:6px;">
                  ${statusBadge}
                  <button class="btn btn-secondary btn-sm" style="padding:2px 7px;font-size:10px;" onclick="AdminApp.goToMatchSchedule('${esc(m.id)}')" title="View in Schedule & Clock">
                    <i class="fa-solid fa-clock"></i> View
                  </button>
                </div>
              </td>
            </tr>
          `;
        }).join('');
      }
    }
  }

  // 2. User Management View (Edit Balance & Info with MySQL Database Persistence)
  let cachedDbUsers = [];

  function renderUserKycCell(u) {
    const step = parseInt(u.kyc_step, 10) || 0;
    const status = u.kyc_status || 'unverified';
    const isPending = typeof status === 'string' && status.startsWith('pending_');
    const pendingStage = isPending ? (parseInt(status.split('_')[1], 10) || (step + 1)) : 0;

    if (isPending) {
      return `
        <div style="display:flex;flex-direction:column;gap:4px;align-items:flex-start;">
          <span class="badge badge-warning" style="font-weight:700;display:inline-flex;align-items:center;gap:4px;">
            <i class="fa-solid fa-hourglass-half"></i> Stage ${pendingStage} Pending
          </span>
          ${u.kyc_notes ? `<span style="font-size:9px;color:var(--text-dim);max-width:160px;line-height:1.2;display:block;" title="${esc(u.kyc_notes)}"><i class="fa-solid fa-receipt"></i> ${esc(u.kyc_notes)}</span>` : ''}
          ${!isSubadmin ? `
          <div style="display:flex;gap:4px;margin-top:2px;">
            <button class="btn btn-sm" style="background:#16a34a;color:#fff;padding:2px 7px;font-size:10px;border-radius:4px;border:none;cursor:pointer;" onclick="AdminApp.approveKycStage(${u.id}, ${pendingStage})" title="Approve Stage ${pendingStage}">
              <i class="fa-solid fa-check"></i> Approve
            </button>
            <button class="btn btn-sm" style="background:#dc2626;color:#fff;padding:2px 7px;font-size:10px;border-radius:4px;border:none;cursor:pointer;" onclick="AdminApp.rejectKycStage(${u.id})" title="Decline Stage ${pendingStage}">
              <i class="fa-solid fa-xmark"></i> Reject
            </button>
          </div>
          ` : ''}
        </div>
      `;
    }

    if (status === 'verified' || step >= 3) {
      return `<span class="badge badge-success"><i class="fa-solid fa-shield-check"></i> Verified (3/3)</span>`;
    }

    if (step > 0) {
      return `<span class="badge badge-purple"><i class="fa-solid fa-shield-halved"></i> Stage ${step}/3 Passed</span>`;
    }

    return `<span class="badge badge-gray"><i class="fa-solid fa-shield"></i> Unverified (0/3)</span>`;
  }

  async function loadUsersFromDb() {
    try {
      const res = await fetch('../api/admin.php?action=users&_t=' + Date.now(), { cache: 'no-store' });
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.users)) {
        cachedDbUsers = data.users.map(u => ({
          id: parseInt(u.id),
          name: u.name,
          email: u.email,
          phone: u.phone || '',
          balance: parseFloat(u.balance) || 0,
          bonus_balance: parseFloat(u.bonus_balance) || 0,
          vip: !!parseInt(u.vip),
          status: u.status || 'active',
          joined: u.joined_at ? (new Date(String(u.joined_at).replace(' ', 'T'))).getTime() : Date.now(),
          subadminRef: u.agent_code || (u.referred_by ? String(u.referred_by) : null),
          subadminName: u.subadmin_name,
          subadminCode: u.agent_code,
          subadminColor: u.subadmin_color,
          referral_code_used: u.referral_code_used || '',
          avatar_initials: u.avatar_initials || '',
          kyc_step: parseInt(u.kyc_step, 10) || 0,
          kyc_status: u.kyc_status || 'unverified',
          kyc_notes: u.kyc_notes || '',
          kyc_submitted_at: u.kyc_submitted_at || null
        }));

        // Sync with local store map for fast lookup
        const uMap = {};
        cachedDbUsers.forEach(u => { uMap[u.email] = u; });
        Store.set('users', uMap);
        return cachedDbUsers;
      } else if (data && !data.ok) {
        console.warn('API returned non-ok status for users:', data.msg);
        showToast('Database: ' + (data.msg || 'Could not fetch users'), 'danger');
      }
    } catch (e) {
      console.warn('Could not load users from database API, using cache:', e);
      showToast('Connection to API endpoint failed. Check network or database.', 'danger');
    }
    const localMap = Store.get('users', {});
    cachedDbUsers = Object.values(localMap);
    return cachedDbUsers;
  }

  async function renderUsersView() {
    const query = (document.getElementById('userSearchInput')?.value || '').toLowerCase();
    const vipFilter = document.getElementById('userVipFilter')?.value || 'all';
    const kycFilter = document.getElementById('userKycFilter')?.value || 'all';

    let userList = cachedDbUsers;
    if (!userList || !userList.length) {
      userList = await loadUsersFromDb();
    }

    // Subadmin filter (scoped to subadmin permissions or selected subadmin)
    let filtered = userList.filter(u => matchesSubadminUser(u));

    // Apply search and filter
    filtered = filtered.filter(u => {
      const matchQ = (u.name || '').toLowerCase().includes(query) || (u.email || '').toLowerCase().includes(query) || (u.phone && String(u.phone).includes(query));
      const matchVip = vipFilter === 'all' ? true : (vipFilter === 'vip' ? u.vip : !u.vip);
      let matchKyc = true;
      if (kycFilter === 'pending') matchKyc = typeof u.kyc_status === 'string' && u.kyc_status.startsWith('pending_');
      else if (kycFilter === 'verified') matchKyc = u.kyc_status === 'verified' || u.kyc_step >= 3;
      else if (kycFilter === 'unverified') matchKyc = (!u.kyc_step || u.kyc_step === 0) && (!u.kyc_status || u.kyc_status === 'unverified');
      return matchQ && matchVip && matchKyc;
    });

    const pendingKycCount = filtered.filter(u => typeof u.kyc_status === 'string' && u.kyc_status.startsWith('pending_')).length;
    setSummary('users', [
      ['Users', filtered.length],
      ['Pending KYC', pendingKycCount],
      ['Total balance', money(filtered.reduce((a, u) => a + (u.balance || 0), 0))],
      ['VIP', filtered.filter(u => u.vip).length],
      ['Banned', filtered.filter(u => u.status === 'banned').length]
    ]);

    const tbody = document.getElementById('userTableBody');
    if (!tbody) return;

    if (!filtered.length) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-dim);">No users found matching query.</td></tr>`;
      return;
    }

    tbody.innerHTML = filtered.map(u => {
      const sub = getSubadmin(u.subadminRef) || (u.subadminCode ? { name: u.subadminName, code: u.subadminCode, color: u.subadminColor || '#0284c7' } : null);
      const subColor = sub ? sub.color : null;
      const rowStyle = subColor ? `style="background:${hexToRgba(subColor, 0.12)}; border-left:4px solid ${subColor};"` : '';

      return `
        <tr class="subadmin-row" ${rowStyle}>
          <td>
            <div class="user-meta-cell">
              <div class="user-avatar-sm" style="${subColor ? `background:${subColor};` : ''}">${esc((u.name || 'PL').substring(0, 2).toUpperCase())}</div>
              <div>
                <div class="user-name-title">${esc(u.name || 'Player')} ${u.vip ? '<span class="badge badge-purple">VIP</span>' : ''}</div>
                <div class="user-email-sub">${esc(u.email || '')}</div>
              </div>
            </div>
          </td>
          <td><span style="font-family:monospace;font-size:9.5px;">${esc(u.phone || 'N/A')}</span></td>
          <td>
            <b class="num" style="color:var(--primary-hover);font-size:11.5px;">${money(u.balance)}</b>
          </td>
          <td>
            ${sub ? `
              <span class="subadmin-pill" style="background:${hexToRgba(sub.color, 0.22)}; color:${sub.color}; border:1px solid ${hexToRgba(sub.color, 0.45)};">
                <span class="sub-dot" style="background:${sub.color};"></span>
                <b>${esc(sub.name)}</b> (${esc(sub.code)})
              </span>
            ` : (u.referral_code_used ? `
              <span class="badge badge-blue" style="font-size:9.5px;" title="Signed up with code ${esc(u.referral_code_used)}">
                <i class="fa-solid fa-ticket"></i> ${esc(u.referral_code_used)}
              </span>
            ` : `<span class="badge badge-gray">Direct / Organic</span>`)}
          </td>
          <td>
            ${renderUserKycCell(u)}
          </td>
          <td>
            <span class="badge badge-${u.status === 'banned' ? 'danger' : (u.status === 'suspended' ? 'warning' : 'success')}">${u.status || 'active'}</span>
          </td>
          <td style="font-size:9px;color:var(--text-dim);">${stamp(u.joined)}</td>
          <td>
            ${isSubadmin ? `<span style="font-size:9px;color:var(--text-dim);"><i class="fa-solid fa-eye"></i> View only</span>` : `
            <div class="table-actions">
              <button class="btn btn-primary btn-sm" onclick="AdminApp.openEditUserFullModal(${u.id || `'${esc(u.email)}'`})" title="Edit User Information & Balance">
                <i class="fa-solid fa-user-pen"></i> Edit / Balance
              </button>
              <button class="btn btn-secondary btn-sm" onclick="AdminApp.openChangePasswordModal('${esc(u.email)}')" title="Change User Password">
                <i class="fa-solid fa-key"></i> Pass
              </button>
              <button class="action-btn ${u.status === 'banned' ? 'approve' : 'decline'}" onclick="AdminApp.toggleUserBanDb(${u.id || `'${esc(u.email)}'`})" title="${u.status === 'banned' ? 'Unban User' : 'Ban User'}">
                <i class="fa-solid fa-${u.status === 'banned' ? 'unlock' : 'ban'}"></i>
              </button>
            </div>
            `}
          </td>
        </tr>
      `;
    }).join('');
  }

  // Refresh live deposits from database
  async function refreshDepositsFromDb() {
    try {
      const res = await fetch('../api/admin.php?action=all_deposits&_t=' + Date.now(), { cache: 'no-store' });
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.deposits)) {
        const dbDeposits = data.deposits.map(d => ({
          id: d.deposit_ref || ('DEP-' + d.id),
          numericId: d.id,
          userName: d.user_name,
          userEmail: d.user_email,
          userPhone: d.user_phone,
          amount: parseFloat(d.amount) || 0,
          bonusAmount: parseFloat(d.bonus_amount || 0),
          method: d.network || d.gateway_name || 'MTN MoMo',
          receivingNumber: d.receiving_number || '',
          ref: d.txn_reference || '',
          subadminRef: d.agent_code || d.subadmin_name || null,
          subadminName: d.subadmin_name || null,
          subadminColor: d.subadmin_color || null,
          status: d.status,
          createdAt: d.created_at ? (new Date(String(d.created_at).replace(' ', 'T'))).getTime() : Date.now(),
          resolvedAt: d.reviewed_at ? (new Date(String(d.reviewed_at).replace(' ', 'T'))).getTime() : null,
          declineReason: d.review_note || null
        }));
        Store.set('admin_deposits', dbDeposits);
        updateNavBadges();
        return dbDeposits;
      }
    } catch (e) {
      console.warn('Error fetching live deposits:', e);
    }
    return Store.get('admin_deposits', []);
  }

  // 3. Deposit Request View (Approving pending user deposits with Subadmin Color Rows)
  async function renderDepositRequestView(skipFetch) {
    if (!skipFetch) {
      await refreshDepositsFromDb();
    }
    const deposits = Store.get('admin_deposits', []);
    let pending = deposits.filter(d => d.status === 'pending' && matchesSubadminDeposit(d));
    const reqQ = (document.getElementById('depositRequestSearchInput')?.value || '').toLowerCase().trim();
    if (reqQ) {
      pending = pending.filter(d => (d.userName || '').toLowerCase().includes(reqQ) || (d.userEmail || '').toLowerCase().includes(reqQ) || (d.ref || '').toLowerCase().includes(reqQ) || (d.id || '').toLowerCase().includes(reqQ));
    }
    setSummary('deposit-request', [
      ['Pending requests', pending.length],
      ['Pending amount', money(pending.reduce((a, d) => a + d.amount, 0))]
    ]);

    const tbody = document.getElementById('depositRequestTableBody');
    if (!tbody) return;

    if (!pending.length) {
      tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-dim);"><i class="fa-solid fa-circle-check" style="font-size:18.5px;margin-bottom:8px;color:var(--primary);display:block"></i>No pending deposit requests. All requests are cleared!</td></tr>`;
      return;
    }

    tbody.innerHTML = pending.map(d => {
      const sub = getSubadmin(d.subadminRef);
      const subColor = sub ? sub.color : null;
      const rowStyle = subColor ? `style="background:${hexToRgba(subColor, 0.14)}; border-left:4px solid ${subColor};"` : '';

      return `
        <tr class="subadmin-row" ${rowStyle}>
          <td><b style="font-family:monospace;color:#fff">${esc(d.id)}</b></td>
          <td>
            <div class="user-meta-cell">
              <div class="user-avatar-sm" style="${subColor ? `background:${subColor};` : ''}">${esc((d.userName || 'PL').substring(0, 2).toUpperCase())}</div>
              <div>
                <div class="user-name-title">${esc(d.userName || 'Player')}</div>
                <div class="user-email-sub">${esc(d.userEmail || '')}</div>
              </div>
            </div>
          </td>
          <td><b class="num" style="color:var(--primary-hover);font-size:11.5px;">${money(d.amount)}</b></td>
          <td>
            <span class="badge badge-info"><i class="fa-solid fa-credit-card"></i> ${esc(d.method)}</span>
            ${d.receivingNumber ? `<div style="font-size:9px;color:var(--text-dim);margin-top:3px;font-family:monospace;">To: ${esc(d.receivingNumber)}</div>` : ''}
          </td>
          <td>
            ${d.ref
              ? `<span style="font-family:monospace;background:rgba(16,185,129,0.14);color:#10b981;border:1px solid rgba(16,185,129,0.3);padding:3px 7px;border-radius:4px;font-size:10px;font-weight:700;">${esc(d.ref)}</span>`
              : `<span class="badge badge-warning" style="font-size:9px;">Awaiting Ref</span>`
            }
          </td>
          <td>
            ${sub ? `
              <span class="subadmin-pill" style="background:${hexToRgba(sub.color, 0.22)}; color:${sub.color}; border:1px solid ${hexToRgba(sub.color, 0.45)};">
                <span class="sub-dot" style="background:${sub.color};"></span>
                <b>${esc(sub.name)}</b> (${esc(sub.code)})
              </span>
            ` : `<span class="badge badge-gray">Direct / Organic</span>`}
          </td>
          <td>
            ${isSubadmin ? `
              <span class="badge badge-warning" style="font-size:10px;padding:4px 8px;" title="Superadmin review and approval required">
                <i class="fa-solid fa-clock"></i> Pending Superadmin Approval
              </span>
            ` : `
            <div class="table-actions">
              <button class="btn btn-primary btn-sm" onclick="AdminApp.approveDeposit('${esc(d.id)}')">
                <i class="fa-solid fa-check"></i> Approve
              </button>
              <button class="btn btn-danger btn-sm" onclick="AdminApp.openDeclineDepositModal('${esc(d.id)}')">
                <i class="fa-solid fa-xmark"></i> Decline
              </button>
            </div>
            `}
          </td>
        </tr>
      `;
    }).join('');
  }

  // 4. Deposit History View (Approved & Declined Summary with Subadmin Color Rows)
  function renderDepositHistoryView() {
    // Subadmin + selected dates drive every number on this page
    const deposits = Store.get('admin_deposits', []).filter(d => matchesSubadminDeposit(d) && inRange(d.createdAt));

    const approvedList = deposits.filter(d => d.status === 'approved');
    const declinedList = deposits.filter(d => d.status === 'declined');
    const pendingList = deposits.filter(d => d.status === 'pending');
    const sum = list => list.reduce((a, b) => a + b.amount, 0);

    const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
    setTxt('histTotalApproved', money(sum(approvedList)));
    setTxt('histTotalDeclined', money(sum(declinedList)));
    setTxt('histPendingAmount', money(sum(pendingList)));
    setTxt('histTotalVolume', money(sum(deposits)));
    setTxt('histApprovedCount', `${approvedList.length} transactions`);
    setTxt('histDeclinedCount', `${declinedList.length} transactions`);
    setTxt('histPendingCount', `${pendingList.length} transactions`);
    setTxt('histVolumeCount', `${deposits.length} transactions`);

    let filtered = deposits;

    // Filter by status
    if (depositFilterStatus !== 'all') {
      filtered = filtered.filter(d => d.status === depositFilterStatus);
    }

    // Search query
    const q = (document.getElementById('depositHistorySearch')?.value || '').toLowerCase();
    if (q) {
      filtered = filtered.filter(d => d.userName.toLowerCase().includes(q) || d.userEmail.toLowerCase().includes(q) || d.ref.toLowerCase().includes(q) || d.id.toLowerCase().includes(q));
    }

    const tbody = document.getElementById('depositHistoryTableBody');
    if (!tbody) return;

    if (!filtered.length) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-dim);">No transactions found for selected filters.</td></tr>`;
      return;
    }

    tbody.innerHTML = filtered.map(d => {
      const sub = getSubadmin(d.subadminRef);
      const subColor = sub ? sub.color : null;
      const rowStyle = subColor ? `style="background:${hexToRgba(subColor, 0.10)}; border-left:4px solid ${subColor};"` : '';

      return `
        <tr class="subadmin-row" ${rowStyle}>
          <td><b style="font-family:monospace;color:#fff">${esc(d.id)}</b></td>
          <td>
            <div class="user-meta-cell">
              <div class="user-avatar-sm" style="${subColor ? `background:${subColor};` : ''}">${esc((d.userName || 'PL').substring(0, 2).toUpperCase())}</div>
              <div>
                <div class="user-name-title">${esc(d.userName || 'Player')}</div>
                <div class="user-email-sub">${esc(d.userEmail || '')}</div>
              </div>
            </div>
          </td>
          <td><b class="num" style="color:#fff;font-size:11px;">${money(d.amount)}</b></td>
          <td><span class="badge badge-info">${esc(d.method)}</span></td>
          <td><span style="font-family:monospace;font-size:9px;">${esc(d.ref)}</span></td>
          <td>
            ${sub ? `
              <span class="subadmin-pill" style="background:${hexToRgba(sub.color, 0.18)}; color:${sub.color}; border:1px solid ${hexToRgba(sub.color, 0.35)};">
                <span class="sub-dot" style="background:${sub.color};"></span>
                <b>${esc(sub.name)}</b> (${esc(sub.code)})
              </span>
            ` : `<span class="badge badge-gray">Direct / Organic</span>`}
          </td>
          <td>
            <span class="badge badge-${d.status === 'approved' ? 'success' : (d.status === 'pending' ? 'warning' : 'danger')}">
              ${d.status}
            </span>
            ${d.declineReason ? `<div style="font-size:9px;color:var(--danger);margin-top:2px;">${esc(d.declineReason)}</div>` : ''}
          </td>
          <td style="font-size:9px;color:var(--text-dim);">${stamp(d.createdAt)}</td>
        </tr>
      `;
    }).join('');
  }

  // 5. User Pending Staked Bets View (with Subadmin Color Rows)
  function renderPendingBetsView() {
    const bets = Store.get('admin_bets', []);
    const users = Store.get('users', {});
    const mine = visibleEmailSet();
    const pending = bets.filter(b => b.status === 'pending' && (!mine || mine.has(b.userEmail)) && inRange(b.placedAt));
    setSummary('pending-bets', [
      ['Pending slips', pending.length],
      ['Total staked', money(pending.reduce((a, b) => a + b.stake, 0))],
      ['Potential payout', money(pending.reduce((a, b) => a + b.returnAmt, 0))]
    ]);

    const tbody = document.getElementById('pendingBetsTableBody');
    if (!tbody) return;

    if (!pending.length) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-dim);"><i class="fa-solid fa-ticket" style="font-size:18.5px;margin-bottom:8px;color:var(--primary);display:block"></i>No pending staked bets.</td></tr>`;
      return;
    }

    tbody.innerHTML = pending.map(b => {
      const u = users[b.userEmail];
      const sub = u ? getSubadmin(u.subadminRef) : null;
      const subColor = sub ? sub.color : null;
      const rowStyle = subColor ? `style="background:${hexToRgba(subColor, 0.10)}; border-left:4px solid ${subColor};"` : '';

      return `
        <tr class="subadmin-row" ${rowStyle}>
          <td><b style="font-family:monospace;color:#fff">${esc(b.id)}</b></td>
          <td>
            <div class="user-meta-cell">
              <div>
                <div class="user-name-title">${esc(b.userName)}</div>
                <div class="user-email-sub">${esc(b.userEmail)}</div>
              </div>
            </div>
          </td>
          <td>
            ${sub ? `
              <span class="subadmin-pill" style="background:${hexToRgba(sub.color, 0.18)}; color:${sub.color}; border:1px solid ${hexToRgba(sub.color, 0.35)};">
                <span class="sub-dot" style="background:${sub.color};"></span>
                <b>${esc(sub.name)}</b> (${esc(sub.code)})
              </span>
            ` : `<span class="badge badge-gray">Direct</span>`}
          </td>
          <td>
            <div style="font-weight:600;color:#fff">${esc(b.matchTitle)}</div>
            <div style="font-size:9px;color:var(--accent);">${esc(b.selection)}</div>
          </td>
          <td><span class="badge badge-purple num">@${b.odds.toFixed(2)}</span></td>
          <td><b class="num" style="color:#fff">${money(b.stake)}</b></td>
          <td><b class="num" style="color:var(--primary-hover)">${money(b.returnAmt)}</b></td>
          <td>
            <div class="table-actions">
              <button class="btn btn-primary btn-sm" onclick="AdminApp.settleBet('${esc(b.id)}', 'won')" title="Declare Won">
                <i class="fa-solid fa-trophy"></i> Win
              </button>
              <button class="btn btn-danger btn-sm" onclick="AdminApp.settleBet('${esc(b.id)}', 'lost')" title="Declare Lost">
                <i class="fa-solid fa-xmark"></i> Lose
              </button>
              <button class="btn btn-secondary btn-sm" onclick="AdminApp.settleBet('${esc(b.id)}', 'void')" title="Void / Refund">
                <i class="fa-solid fa-rotate-left"></i> Void
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  // 6. Help Line & Customer Support Center View
  function renderSupportView() {
    const tickets = Store.get('admin_tickets', []).filter(t => subMatches(refOfEmail(t.userEmail)) && inRange(t.createdAt));
    setSummary('support', [
      ['Tickets', tickets.length],
      ['Open', tickets.filter(t => t.status === 'open').length],
      ['Closed', tickets.filter(t => t.status !== 'open').length]
    ]);
    const ticketListEl = document.getElementById('supportTicketList');
    if (!ticketListEl) return;

    ticketListEl.innerHTML = tickets.map((t, idx) => `
      <div onclick="AdminApp.selectSupportTicket('${esc(t.id)}')" style="padding:14px;border-bottom:1px solid var(--border);cursor:pointer;transition:var(--transition);background:${selectedTicketId === t.id ? 'var(--bg-card-hover)' : 'transparent'};">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
          <b style="color:#fff;font-size:10.5px;">${esc(t.userName)}</b>
          <span class="badge badge-${t.status === 'open' ? 'warning' : 'success'}">${t.status}</span>
        </div>
        <div style="font-size:9.5px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${esc(t.subject)}</div>
        <div style="font-size:9px;color:var(--text-dim);margin-top:4px;">${stamp(t.createdAt)} &middot; Priority: <span style="text-transform:uppercase;color:${t.priority==='high'?'var(--danger)':'var(--accent)'}">${t.priority}</span></div>
      </div>
    `).join('');

    renderActiveTicketChat();
  }

  let selectedTicketId = 'TICK-801';
  function renderActiveTicketChat() {
    const tickets = Store.get('admin_tickets', []);
    const t = tickets.find(x => x.id === selectedTicketId) || tickets[0];
    const box = document.getElementById('supportChatBox');
    if (!box || !t) return;

    selectedTicketId = t.id;

    const msgsHtml = (t.messages || []).map(m => `
      <div style="margin-bottom:14px;display:flex;flex-direction:column;align-items:${m.sender === 'admin' ? 'flex-end' : 'flex-start'};">
        <div style="max-width:80%;padding:10px 14px;border-radius:12px;font-size:10px;line-height:1.4;background:${m.sender === 'admin' ? 'var(--primary)' : 'var(--bg-card)'};color:#fff;border:${m.sender === 'admin' ? 'none' : '1px solid var(--border)'};">
          ${esc(m.text)}
        </div>
        <span style="font-size:9px;color:var(--text-dim);margin-top:3px;">${stamp(m.time)} &middot; ${m.sender === 'admin' ? 'Support Admin' : esc(t.userName)}</span>
      </div>
    `).join('');

    box.innerHTML = `
      <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
        <div>
          <h4 style="color:#fff;font-size:11.5px;">${esc(t.subject)}</h4>
          <span style="font-size:9px;color:var(--text-dim)">User: ${esc(t.userName)} (${esc(t.userEmail)})</span>
        </div>
        <div style="display:flex;gap:8px;">
          <button class="btn btn-sm ${t.status==='resolved'?'btn-secondary':'btn-primary'}" onclick="AdminApp.toggleTicketStatus('${esc(t.id)}')">
            <i class="fa-solid fa-${t.status==='resolved'?'envelope':'circle-check'}"></i> ${t.status==='resolved'?'Re-open':'Mark Resolved'}
          </button>
        </div>
      </div>
      <div style="flex:1;overflow-y:auto;padding:18px;" id="chatScrollArea">
        ${msgsHtml}
      </div>
      <div style="padding:14px 18px;border-top:1px solid var(--border);background:var(--bg-body);display:flex;gap:10px;">
        <input type="text" id="adminReplyInput" class="form-input" placeholder="Type response to user..." onkeypress="if(event.key==='Enter')AdminApp.sendSupportReply()">
        <button class="btn btn-primary" onclick="AdminApp.sendSupportReply()"><i class="fa-solid fa-paper-plane"></i> Send</button>
      </div>
    `;

    setTimeout(() => {
      const el = document.getElementById('chatScrollArea');
      if (el) el.scrollTop = el.scrollHeight;
    }, 50);
  }

  // 7. Traffic & DDoS Protection Console
  // NOTE: like the rest of this admin build, telemetry is simulated in the browser (localStorage). The settings are
  // real and persisted; the sessions / threats they act on are generated by guardTick() every 3 seconds.
  const GUARD_PAGES = ['/index.php', '/get_live_matches.php', '/login.php', '/signup.php', '/profile.php', '/place_bet.php'];
  const GUARD_DEVICES = ['Chrome · Android', 'Safari · iPhone', 'Chrome · Windows', 'Firefox · Linux', 'Edge · Windows', 'Samsung Internet · Android'];
  const GUARD_BOTS = ['sqlmap/1.7.2', 'Nikto/2.5.0', 'python-requests/2.31', 'Scrapy/2.11', 'masscan/1.3', 'Wget (scanner)'];
  const GUARD_EXPLOITS = [
    ['/login.php?user=admin\' OR \'1\'=\'1', 'SQL injection signature in query string'],
    ['/get_live_matches.php?id=1 UNION SELECT', 'UNION-based SQLi probe'],
    ['/admin/../../etc/passwd', 'Path traversal attempt'],
    ['/index.php?q=<script>alert(1)<\/script>', 'Reflected XSS payload']
  ];
  const GUARD_DEFAULTS = {
    guardEnabled: true, botFilter: true, rateLimiter: true, underAttack: false,
    maxConcurrentUsers: 50, burstThreshold: 80, maxReqPerMin: 60, inactivityTimeout: 180, cooldownSeconds: 10
  };
  let guardHistory = [];
  let guardTrafficChart = null, guardRamChart = null;
  let guardTimer = null;

  const gRnd = (a, b) => Math.floor(Math.random() * (b - a + 1)) + a;
  const gPick = arr => arr[Math.floor(Math.random() * arr.length)];
  const gRandIp = () => `${gPick([41, 102, 105, 154, 160, 197])}.${gRnd(1, 254)}.${gRnd(1, 254)}.${gRnd(1, 254)}`;
  const gPad = n => String(n).padStart(2, '0');
  const gStamp = ts => { const d = new Date(ts); return `${d.getFullYear()}-${gPad(d.getMonth() + 1)}-${gPad(d.getDate())} ${gPad(d.getHours())}:${gPad(d.getMinutes())}:${gPad(d.getSeconds())}`; };
  const gClock = ts => { const d = new Date(ts); return `${gPad(d.getHours())}:${gPad(d.getMinutes())}:${gPad(d.getSeconds())}`; };
  const gAge = s => s < 60 ? `${s}s` : s < 3600 ? `${Math.floor(s / 60)}m ${s % 60}s` : `${Math.floor(s / 3600)}h ${Math.floor((s % 3600) / 60)}m`;
  const gIsBanned = (sec, ip) => (sec.blockedIps || []).some(x => x.ip === ip);

  function gNewVisitor(now) {
    return { ip: gRandIp(), page: gPick(GUARD_PAGES), device: gPick(GUARD_DEVICES), since: now - gRnd(5, 400) * 1000, lastSeen: now, reqs: gRnd(1, 40), idle: Math.random() < 0.2 };
  }

  // Fills in anything missing (first run, or data saved by an older build). Returns true if it changed anything.
  function ensureGuard(sec) {
    let ch = false;
    const now = Date.now();
    if (!sec.guard) { sec.guard = Object.assign({}, GUARD_DEFAULTS); ch = true; }
    else Object.keys(GUARD_DEFAULTS).forEach(k => { if (sec.guard[k] === undefined) { sec.guard[k] = GUARD_DEFAULTS[k]; ch = true; } });
    if (!Array.isArray(sec.blockedIps)) { sec.blockedIps = []; ch = true; }
    if (!Array.isArray(sec.visitors)) { sec.visitors = Array.from({ length: gRnd(6, 12) }, () => gNewVisitor(now)); ch = true; }
    if (!Array.isArray(sec.cooldowns)) { sec.cooldowns = []; ch = true; }
    if (!Array.isArray(sec.threats)) {
      sec.threats = [
        { type: 'RATE_LIMIT_EXCEEDED', ip: '154.163.206.66', uri: '/get_live_matches.php', details: 'Exceeded 60 req/min (Count: 61)', ts: now - 3600e3 * 2 },
        { type: 'BAD_BOT', ip: '185.220.101.9', uri: '/login.php', details: 'Blocked scanner user-agent: sqlmap/1.7.2', ts: now - 3600e3 * 5 },
        { type: 'RATE_LIMIT_EXCEEDED', ip: '154.161.18.26', uri: '/login.php', details: 'Exceeded 60 req/min (Count: 63)', ts: now - 3600e3 * 9 },
        { type: 'DOS_BURST', ip: '194.26.29.112', uri: '/index.php', details: '212 req/10s exceeded burst threshold (80)', ts: now - 3600e3 * 14 }
      ];
      ch = true;
    }
    if (!Array.isArray(sec.mitigationTs)) { sec.mitigationTs = sec.threats.map(t => t.ts); ch = true; }
    if (!sec.ramLimitMb) { sec.ramLimitMb = 128; sec.ramMb = 12; sec.ramPeakMb = 12; ch = true; }
    if (sec.queued == null) { sec.queued = 0; ch = true; }
    if (sec.activeConcurrentUsers !== sec.visitors.length) { sec.activeConcurrentUsers = sec.visitors.length; ch = true; }
    return ch;
  }

  function loadGuard() {
    const sec = Store.get('admin_security', {});
    if (ensureGuard(sec)) Store.set('admin_security', sec);
    return sec;
  }

  // Under Attack Mode halves the caps and triples the cooldown
  function guardLimits(g) {
    const k = g.underAttack ? 0.5 : 1;
    return {
      max: Math.max(1, Math.floor(g.maxConcurrentUsers * k)),
      burst: Math.max(5, Math.floor(g.burstThreshold * k)),
      perMin: Math.max(5, Math.floor(g.maxReqPerMin * k)),
      idle: g.inactivityTimeout,
      cooldown: g.cooldownSeconds * (g.underAttack ? 3 : 1)
    };
  }

  function guardTick() {
    const sec = loadGuard();
    const g = sec.guard, L = guardLimits(g), now = Date.now();
    let blocked = 0, reqTick = 0;

    // Sessions: release idle slots and banned IPs, random departures, then arrivals
    sec.visitors = sec.visitors.filter(v => (now - v.lastSeen) < L.idle * 1000 && !gIsBanned(sec, v.ip) && (v.idle || Math.random() > 0.04));
    sec.visitors.forEach(v => {
      if (!v.idle && Math.random() < 0.75) {
        const r = gRnd(1, 5);
        v.reqs += r; reqTick += r; v.lastSeen = now;
        if (Math.random() < 0.2) v.page = gPick(GUARD_PAGES);
      }
    });
    if (Math.random() < (g.underAttack ? 0.8 : 0.5)) {
      if (g.guardEnabled && sec.visitors.length >= L.max) sec.queued++;
      else if (sec.visitors.length < 500) sec.visitors.push(gNewVisitor(now));
    }
    if (g.guardEnabled && sec.visitors.length > L.max) { sec.queued += sec.visitors.length - L.max; sec.visitors.length = L.max; }

    // Threats: only the protections that are switched on can catch anything
    if (g.guardEnabled && Math.random() < (g.underAttack ? 0.35 : 0.07)) {
      const kinds = [];
      if (g.rateLimiter) kinds.push('RATE_LIMIT_EXCEEDED', 'DOS_BURST');
      if (g.botFilter) kinds.push('BAD_BOT', 'EXPLOIT_PROBE');
      if (kinds.length) {
        const kind = gPick(kinds);
        const ip = gRandIp();
        if (!gIsBanned(sec, ip)) {
          let uri = gPick(GUARD_PAGES), details = '';
          if (kind === 'RATE_LIMIT_EXCEEDED') details = `Exceeded ${L.perMin} req/min (Count: ${L.perMin + gRnd(1, 9)})`;
          else if (kind === 'DOS_BURST') details = `${L.burst + gRnd(20, 300)} req/10s exceeded burst threshold (${L.burst})`;
          else if (kind === 'BAD_BOT') { uri = '/login.php'; details = `Blocked scanner user-agent: ${gPick(GUARD_BOTS)}`; }
          else { const x = gPick(GUARD_EXPLOITS); uri = x[0]; details = x[1]; }
          sec.threats.unshift({ type: kind, ip, uri, details, ts: now });
          sec.threats.length = Math.min(sec.threats.length, 100);
          sec.mitigationTs.push(now);
          blocked = 1;
          reqTick += kind === 'DOS_BURST' ? gRnd(60, 200) : gRnd(5, 25);
          if (kind === 'RATE_LIMIT_EXCEEDED' || kind === 'DOS_BURST') sec.cooldowns.push({ ip, until: now + L.cooldown * 1000 });
        }
      }
    }
    if (g.underAttack) reqTick += gRnd(10, 60);

    sec.cooldowns = sec.cooldowns.filter(c => c.until > now);
    sec.mitigationTs = sec.mitigationTs.filter(t => t > now - 86400e3).slice(-2000);
    sec.activeConcurrentUsers = sec.visitors.length;
    sec.ramMb = Math.round(12 + sec.visitors.length * 0.45 + gRnd(0, 2));
    sec.ramPeakMb = Math.max(sec.ramPeakMb || 0, sec.ramMb);

    guardHistory.push({ t: gClock(now), a: sec.visitors.length, v: Math.round(reqTick * 20), b: blocked });
    if (guardHistory.length > 30) guardHistory.shift();

    Store.set('admin_security', sec);
    if (currentView === 'traffic-guard') renderGuardLive();
  }

  function startGuardEngine() {
    if (guardTimer) clearInterval(guardTimer);
    guardTimer = setInterval(guardTick, 3000);
  }

  // Charts (Chart.js is loaded from a CDN; if it is unavailable the numbers and tables still work)
  function ensureGuardCharts() {
    const tEl = document.getElementById('tgTrafficChart');
    const rEl = document.getElementById('tgRamChart');
    if (typeof Chart === 'undefined') {
      [tEl, rEl].forEach(el => { if (el && el.parentNode && !el.parentNode.querySelector('.tg-nochart')) el.parentNode.insertAdjacentHTML('beforeend', '<div class="tg-nochart form-hint" style="text-align:center;padding-top:90px;">Chart library could not be loaded (check internet connection).</div>'); });
      return;
    }
    if (tEl && !guardTrafficChart) {
      const axis = { ticks: { color: '#64748b', font: { size: 9 }, maxTicksLimit: 8 }, grid: { color: 'rgba(148,163,184,0.08)' } };
      guardTrafficChart = new Chart(tEl, {
        type: 'line',
        data: {
          labels: [],
          datasets: [
            { label: 'Active Visitors', data: [], borderColor: '#f59e0b', backgroundColor: '#f59e0b', borderWidth: 2, pointRadius: 2, tension: 0.3 },
            { label: 'Request Velocity (Req/min)', data: [], borderColor: '#38bdf8', backgroundColor: '#38bdf8', borderWidth: 2, borderDash: [5, 4], pointRadius: 2, tension: 0.3 },
            { label: 'Blocked Threats', data: [], borderColor: '#ef4444', backgroundColor: '#ef4444', borderWidth: 2, pointRadius: 2, tension: 0.3 }
          ]
        },
        options: {
          responsive: true, maintainAspectRatio: false, animation: false,
          interaction: { mode: 'index', intersect: false },
          plugins: { legend: { labels: { color: '#94a3b8', boxWidth: 10, font: { size: 10 } } } },
          scales: { x: axis, y: Object.assign({ beginAtZero: true }, axis) }
        }
      });
    }
    if (rEl && !guardRamChart) {
      guardRamChart = new Chart(rEl, {
        type: 'doughnut',
        data: { labels: ['RAM used (MB)', 'Free (MB)'], datasets: [{ data: [0, 1], backgroundColor: ['#38bdf8', '#1f2937'], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%', animation: false, plugins: { legend: { display: false } } }
      });
    }
  }

  function renderGuardLive() {
    const sec = loadGuard();
    const g = sec.guard, L = guardLimits(g), now = Date.now();
    const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };

    // KPI cards
    const active = sec.visitors.length;
    const load = Math.min(100, Math.round(active / L.max * 100));
    set('tgActive', active);
    set('tgMax', L.max);
    set('tgLoadTxt', `Load: ${load}%`);
    const bar = document.getElementById('tgLoadBar');
    if (bar) { bar.style.width = load + '%'; bar.className = 'meter-bar-fill ' + (load >= 85 ? 'red' : load >= 60 ? 'amber' : 'green'); }
    const st = document.getElementById('tgStatus');
    if (st) {
      let txt = 'GUARD ACTIVE', cls = '';
      if (!g.guardEnabled) { txt = 'GUARD OFF'; cls = 'off'; }
      else if (g.underAttack) { txt = 'UNDER ATTACK'; cls = 'bad'; }
      else if (active >= L.max) { txt = 'AT CAPACITY'; cls = 'warn'; }
      st.textContent = txt; st.className = 'tg-status ' + cls;
    }
    set('tgThreats', sec.mitigationTs.filter(t => t > now - 86400e3).length.toLocaleString());
    set('tgCooldowns', sec.cooldowns.length);
    set('tgRam', `${sec.ramMb} MB`);
    set('tgRamPeak', `Peak: ${sec.ramPeakMb} MB`);
    set('tgClock', `Time: ${gClock(now)}`);

    // Charts
    ensureGuardCharts();
    if (guardTrafficChart && guardTrafficChart.data) {
      guardTrafficChart.data.labels = guardHistory.map(p => p.t);
      if (guardTrafficChart.data.datasets && guardTrafficChart.data.datasets.length >= 3) {
        guardTrafficChart.data.datasets[0].data = guardHistory.map(p => p.a);
        guardTrafficChart.data.datasets[1].data = guardHistory.map(p => p.v);
        guardTrafficChart.data.datasets[2].data = guardHistory.map(p => p.b);
      }
      if (typeof guardTrafficChart.update === 'function') guardTrafficChart.update('none');
    }
    if (guardRamChart && guardRamChart.data && guardRamChart.data.datasets && guardRamChart.data.datasets[0]) {
      guardRamChart.data.datasets[0].data = [sec.ramMb, Math.max(0, sec.ramLimitMb - sec.ramMb)];
      if (typeof guardRamChart.update === 'function') guardRamChart.update('none');
    }

    // Threat log
    const tBody = document.getElementById('tgThreatBody');
    if (tBody) {
      const tone = { RATE_LIMIT_EXCEEDED: 'warning', DOS_BURST: 'danger', BAD_BOT: 'purple', EXPLOIT_PROBE: 'danger', MANUAL_BLOCK: 'gray' };
      tBody.innerHTML = sec.threats.length ? sec.threats.slice(0, 40).map(t => {
        const banned = gIsBanned(sec, t.ip);
        return `<tr>
          <td><span class="badge badge-${tone[t.type] || 'gray'} tg-mono">${esc(t.type)}</span></td>
          <td class="tg-mono" style="color:#f87171;">${esc(t.ip)}</td>
          <td class="tg-mono">${esc(t.uri)}</td>
          <td style="color:var(--text-dim);">${esc(t.details)}</td>
          <td class="tg-mono" style="color:var(--text-dim);">${gStamp(t.ts)}</td>
          <td><button class="btn btn-secondary btn-sm" ${banned ? 'disabled' : ''} onclick="AdminApp.banIp('${esc(t.ip)}')"><i class="fa-solid fa-ban"></i> ${banned ? 'Banned' : 'Ban IP'}</button></td>
        </tr>`;
      }).join('') : `<tr><td colspan="6" style="text-align:center;padding:24px;color:var(--text-dim);">No threats logged.</td></tr>`;
    }

    // Active visitors
    set('tgVisitorCount', active);
    const vBody = document.getElementById('tgVisitorBody');
    if (vBody) {
      vBody.innerHTML = active ? sec.visitors.slice().sort((a, b) => b.lastSeen - a.lastSeen).map(v => `<tr>
          <td class="tg-mono" style="color:#fff;">${esc(v.ip)}</td>
          <td class="tg-mono">${esc(v.page)}</td>
          <td>${esc(v.device)}</td>
          <td>${gAge(Math.floor((now - v.since) / 1000))}</td>
          <td style="color:var(--text-dim);">${gAge(Math.floor((now - v.lastSeen) / 1000))} ago</td>
          <td class="num">${v.reqs}</td>
          <td><button class="btn btn-secondary btn-sm" onclick="AdminApp.banIp('${esc(v.ip)}')"><i class="fa-solid fa-ban"></i> Ban IP</button></td>
        </tr>`).join('') : `<tr><td colspan="7" style="text-align:center;padding:24px;color:var(--text-dim);">No active visitors right now.</td></tr>`;
    }

    // Banned IPs
    const ipTbody = document.getElementById('guardBlockedIpTableBody');
    if (ipTbody) {
      ipTbody.innerHTML = sec.blockedIps.length ? sec.blockedIps.map(item => `
        <tr>
          <td><b class="tg-mono" style="color:#fff">${esc(item.ip)}</b></td>
          <td><span style="color:var(--danger)">${esc(item.reason)}</span></td>
          <td><span class="badge badge-danger">${Number(item.hits).toLocaleString()} blocks</span></td>
          <td class="tg-mono" style="color:var(--text-dim);">${esc(item.date)}</td>
          <td><button class="btn btn-secondary btn-sm" onclick="AdminApp.unblockIp('${esc(item.ip)}')"><i class="fa-solid fa-key"></i> Unban IP</button></td>
        </tr>`).join('') : `<tr><td colspan="5" style="text-align:center;padding:24px;color:var(--text-dim);">No banned IP addresses.</td></tr>`;
    }
  }

  // Full render (on navigation / after a save): also loads the settings form, which live ticks must not overwrite
  function renderTrafficGuardView() {
    const sec = loadGuard();
    const g = sec.guard;
    const chk = (id, v) => { const el = document.getElementById(id); if (el) el.checked = !!v; };
    const num = (id, v) => { const el = document.getElementById(id); if (el) el.value = v; };
    chk('tgEngine', g.guardEnabled); chk('tgBotFilter', g.botFilter); chk('tgRateLimiter', g.rateLimiter);
    num('tgMaxUsers', g.maxConcurrentUsers); num('tgBurst', g.burstThreshold); num('tgPerMin', g.maxReqPerMin);
    num('tgInactivity', g.inactivityTimeout); num('tgCooldown', g.cooldownSeconds);
    renderGuardAttackBtn();
    if (!guardHistory.length) {
      const now = Date.now(), a = sec.visitors.length;
      guardHistory = Array.from({ length: 30 }, (_, i) => ({ t: gClock(now - (29 - i) * 3000), a: Math.max(0, a + gRnd(-2, 2)), v: Math.max(0, (a + gRnd(-2, 2)) * 20), b: 0 }));
    }
    renderGuardLive();
    if (guardTrafficChart && typeof guardTrafficChart.resize === 'function') guardTrafficChart.resize();
    if (guardRamChart && typeof guardRamChart.resize === 'function') guardRamChart.resize();
  }

  function renderGuardAttackBtn() {
    const g = loadGuard().guard;
    const btn = document.getElementById('tgAttackBtn');
    if (!btn) return;
    btn.classList.toggle('on', !!g.underAttack);
    const label = btn.querySelector('span');
    if (label) label.textContent = g.underAttack ? 'Under Attack Mode: ON' : 'Under Attack Mode';
  }

  function toggleUnderAttack() {
    if (denyWrite()) return;
    const sec = loadGuard();
    sec.guard.underAttack = !sec.guard.underAttack;
    Store.set('admin_security', sec);
    renderGuardAttackBtn();
    renderGuardLive();
    showToast(sec.guard.underAttack ? 'Under Attack Mode ON — caps and thresholds halved, cooldowns tripled.' : 'Under Attack Mode OFF — normal limits restored.', sec.guard.underAttack ? 'error' : 'success');
  }

  function resetGuardSessions() {
    if (denyWrite()) return;
    if (!confirm('Reset all active visitor sessions and clear active cooldowns?')) return;
    const sec = loadGuard();
    sec.visitors = [];
    sec.cooldowns = [];
    sec.queued = 0;
    sec.activeConcurrentUsers = 0;
    Store.set('admin_security', sec);
    renderGuardLive();
    showToast('All sessions and cooldowns reset.', 'info');
  }

  function saveGuardConfig() {
    if (denyWrite()) return;
    const val = id => parseInt(document.getElementById(id).value, 10);
    const rules = [
      ['tgMaxUsers', 'Max concurrent users', 1, 100000],
      ['tgBurst', 'DoS burst threshold', 5, 10000],
      ['tgPerMin', 'Max requests per minute', 5, 10000],
      ['tgInactivity', 'Inactivity timeout', 30, 3600],
      ['tgCooldown', 'Rate limit cooldown', 1, 3600]
    ];
    for (const [id, name, lo, hi] of rules) {
      const v = val(id);
      if (!Number.isInteger(v) || v < lo || v > hi) { showToast(`${name} must be a whole number from ${lo} to ${hi}.`, 'error'); return; }
    }
    const sec = loadGuard();
    Object.assign(sec.guard, {
      guardEnabled: document.getElementById('tgEngine').checked,
      botFilter: document.getElementById('tgBotFilter').checked,
      rateLimiter: document.getElementById('tgRateLimiter').checked,
      maxConcurrentUsers: val('tgMaxUsers'), burstThreshold: val('tgBurst'), maxReqPerMin: val('tgPerMin'),
      inactivityTimeout: val('tgInactivity'), cooldownSeconds: val('tgCooldown')
    });
    Store.set('admin_security', sec);
    renderGuardLive();
    showToast('Traffic guard configuration saved & applied.', 'success');
  }

  function banIp(ip, reason) {
    if (denyWrite()) return;
    const sec = loadGuard();
    if (gIsBanned(sec, ip)) return;
    const hit = sec.threats.find(t => t.ip === ip);
    sec.blockedIps.unshift({
      ip,
      reason: reason || (hit ? `Banned from threat log: ${hit.type}` : 'Banned by administrator from active visitors'),
      date: gStamp(Date.now()),
      hits: sec.threats.filter(t => t.ip === ip).length || 1
    });
    sec.visitors = sec.visitors.filter(v => v.ip !== ip);
    sec.cooldowns = sec.cooldowns.filter(c => c.ip !== ip);
    sec.activeConcurrentUsers = sec.visitors.length;
    Store.set('admin_security', sec);
    renderGuardLive();
    showToast(`IP ${ip} banned.`, 'success');
  }

  function clearThreatLogs() {
    if (denyWrite()) return;
    if (!confirm('Clear all threat log entries?')) return;
    const sec = loadGuard();
    sec.threats = [];
    Store.set('admin_security', sec);
    renderGuardLive();
    showToast('Threat logs cleared.', 'info');
  }

  // 8. Subadmin Management View
  function renderSubadminView() {
    const subadmins = Store.get('admin_subadmins', []);
    const users = Object.values(Store.get('users', {}));
    const deposits = Store.get('admin_deposits', []);

    const tbody = document.getElementById('subadminTableBody');
    if (!tbody) return;

    tbody.innerHTML = subadmins.map(s => {
      const myMembers = users.filter(u => u.subadminRef === s.code);
      const myDeposits = deposits.filter(d => d.subadminRef === s.code);
      const approvedDep = myDeposits.filter(d => d.status === 'approved').reduce((a, b) => a + b.amount, 0);
      const referralLink = `${window.location.origin}/signup.php?ref=${s.code}`;
      const loginPageUrl = `login.php?code=${s.code}`;
      const rowStyle = `style="background:${hexToRgba(s.color, 0.14)}; border-left:4px solid ${s.color};"`;

      return `
        <tr class="subadmin-row" ${rowStyle}>
          <td>
            <div style="display:flex;align-items:center;justify-content:center;">
              <span class="sub-dot" style="background:${s.color}; width:16px; height:16px; box-shadow:0 0 10px ${s.color};"></span>
            </div>
          </td>
          <td><b style="font-family:monospace;color:#fff">${esc(s.code)}</b></td>
          <td>
            <div style="font-weight:600;color:#fff">${esc(s.name)}</div>
            <div style="font-size:9px;color:var(--text-dim)">${esc(s.email)} &middot; ${esc(s.phone)}</div>
          </td>
          <td><span class="badge" style="background:${hexToRgba(s.color, 0.2)}; color:${s.color}; border:1px solid ${s.color};">${s.commissionPct}% Share</span></td>
          <td><b class="num" style="color:var(--accent)">${myMembers.length} Members</b></td>
          <td><b class="num" style="color:var(--primary-hover)">${money(approvedDep)}</b></td>
          <td>
            <div style="display:flex;align-items:center;gap:6px;">
              <input type="text" readonly value="${esc(referralLink)}" style="background:var(--bg-body);border:1px solid var(--border);border-radius:4px;padding:4px 8px;font-size:9px;color:#fff;width:145px;">
              <button class="btn btn-secondary btn-sm" onclick="navigator.clipboard.writeText('${esc(referralLink)}');AdminApp.showToast('Referral link copied!','success')" title="Copy Referral Link">
                <i class="fa-solid fa-copy"></i>
              </button>
            </div>
          </td>
          <td>
            <div class="table-actions">
              <a href="${loginPageUrl}" target="_blank" class="btn btn-sm" style="background:${hexToRgba(s.color, 0.25)}; color:${s.color}; border:1px solid ${s.color}; font-weight:700;" title="Open Custom Colored Login Page">
                <i class="fa-solid fa-arrow-right-to-bracket"></i> Login Page
              </a>
              <button class="btn btn-secondary btn-sm" onclick="AdminApp.openEditSubadminModal('${esc(s.id)}')">
                <i class="fa-solid fa-pen"></i> Edit
              </button>
              <button class="btn btn-danger btn-sm" style="background:#dc2626;border-color:#dc2626;color:#fff;" onclick="AdminApp.deleteSubadmin('${esc(s.id)}', '${esc(s.name)}')">
                <i class="fa-solid fa-trash-can"></i> Delete
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  // 9. Withdrawal Request View
  function renderWithdrawalsView() {
    const mine = visibleEmailSet();
    const withdrawals = Store.get('admin_withdrawals', []).filter(w => (!mine || mine.has(w.userEmail)));
    const wsum = st => money(withdrawals.filter(w => w.status === st).reduce((a, w) => a + w.amount, 0));
    setSummary('withdrawals', [
      ['Pending', `${withdrawals.filter(w => w.status === 'pending').length} · ${wsum('pending')}`],
      ['Approved', `${withdrawals.filter(w => w.status === 'approved').length} · ${wsum('approved')}`],
      ['Declined', `${withdrawals.filter(w => w.status === 'declined').length} · ${wsum('declined')}`]
    ]);
    const tbody = document.getElementById('withdrawalTableBody');
    if (!tbody) return;

    if (!withdrawals.length) {
      tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-dim);">No withdrawal requests.</td></tr>`;
      return;
    }

    tbody.innerHTML = withdrawals.map(w => `
      <tr>
        <td><b style="font-family:monospace;color:#fff">${esc(w.id)}</b></td>
        <td>
          <div class="user-meta-cell">
            <div>
              <div class="user-name-title">${esc(w.userName)}</div>
              <div class="user-email-sub">${esc(w.userEmail)}</div>
            </div>
          </div>
        </td>
        <td>
          <b class="num" style="color:#fff;font-size:11px;">${money(w.amount)}</b>
          <div style="font-size:9px;color:var(--text-dim)">Fee: ${money(w.fee)} &middot; Net: <span style="color:var(--primary-hover)">${money(w.net)}</span></div>
        </td>
        <td>
          <div style="font-weight:600;color:#fff">${esc(w.method)}</div>
          <div style="font-size:9px;font-family:monospace;color:var(--accent);">${esc(w.accountNumber)} (${esc(w.accountName)})</div>
        </td>
        <td>
          <span class="badge badge-${w.status === 'approved' ? 'success' : (w.status === 'pending' ? 'warning' : 'danger')}">
            ${w.status}
          </span>
          ${w.reviewNote ? `<div style="font-size:9px;color:var(--danger);margin-top:3px;max-width:180px;line-height:1.2;">Reason: ${esc(w.reviewNote)}</div>` : ''}
        </td>
        <td style="font-size:9px;color:var(--text-dim);">${stamp(w.createdAt)}</td>
        <td>
          ${w.status === 'pending' ? `
            <div class="table-actions">
              <button class="btn btn-primary btn-sm" onclick="AdminApp.approveWithdrawal('${esc(w.id)}')">
                <i class="fa-solid fa-check"></i> Payout
              </button>
              <button class="btn btn-danger btn-sm" onclick="AdminApp.openDeclineWithdrawalModal('${esc(w.id)}')">
                <i class="fa-solid fa-xmark"></i> Decline
              </button>
            </div>
          ` : `<span style="font-size:9px;color:var(--text-dim);">${w.status === 'declined' ? 'Declined & Refunded' : 'Processed'}</span>`}
        </td>
      </tr>
    `).join('');
  }

  // 10. Team Management View (Grouped by Sport Type with Custom Direct Emblem Upload & SVG Fallback)
  let teamSportFilter = 'all';
  let teamSearchQuery = '';
  const selectedTeamIds = new Set();

  function onTeamCheckChange(cb) {
    if (!cb) return;
    const id = String(cb.dataset.teamId || '');
    if (!id) return;
    if (cb.checked) {
      selectedTeamIds.add(id);
    } else {
      selectedTeamIds.delete(id);
    }
    const card = cb.closest('.card-panel');
    if (card) {
      if (cb.checked) {
        card.style.borderColor = 'var(--primary)';
        card.style.background = 'rgba(10, 182, 70, 0.08)';
      } else {
        card.style.borderColor = 'var(--border)';
        card.style.background = 'var(--bg-card)';
      }
    }
    updateSelectedTeamsToolbar();
  }

  function toggleSelectAllTeams(checked) {
    const checkboxes = document.querySelectorAll('.team-checkbox');
    checkboxes.forEach(cb => {
      const id = String(cb.dataset.teamId || '');
      if (!id) return;
      cb.checked = !!checked;
      if (checked) {
        selectedTeamIds.add(id);
      } else {
        selectedTeamIds.delete(id);
      }
      const card = cb.closest('.card-panel');
      if (card) {
        if (checked) {
          card.style.borderColor = 'var(--primary)';
          card.style.background = 'rgba(10, 182, 70, 0.08)';
        } else {
          card.style.borderColor = 'var(--border)';
          card.style.background = 'var(--bg-card)';
        }
      }
    });
    updateSelectedTeamsToolbar();
  }

  function updateSelectedTeamsToolbar() {
    const countEl = document.getElementById('selectedTeamsCount');
    const btn = document.getElementById('btnDeleteSelectedTeams');
    const btnSched = document.getElementById('btnScheduleSelectedPair');
    const selectAllCb = document.getElementById('selectAllTeamsCb');
    const count = selectedTeamIds.size;
    if (countEl) countEl.textContent = count;
    if (btn) {
      btn.style.display = count > 0 ? 'inline-flex' : 'none';
    }
    if (btnSched) {
      btnSched.style.display = count >= 2 ? 'inline-flex' : 'none';
    }
    if (selectAllCb) {
      const visibleCheckboxes = document.querySelectorAll('.team-checkbox');
      if (visibleCheckboxes.length > 0) {
        let checkedCount = 0;
        visibleCheckboxes.forEach(cb => { if (cb.checked) checkedCount++; });
        selectAllCb.checked = (checkedCount === visibleCheckboxes.length);
        selectAllCb.indeterminate = (checkedCount > 0 && checkedCount < visibleCheckboxes.length);
      } else {
        selectAllCb.checked = false;
        selectAllCb.indeterminate = false;
      }
    }
  }

  function scheduleMatchFromSelectedTeams() {
    const ids = Array.from(selectedTeamIds);
    if (ids.length < 2) {
      showToast('Please select at least 2 teams to create a match.', 'error');
      return;
    }
    const teams = Store.get('admin_teams', []);
    const t1 = teams.find(t => String(t.id) === String(ids[0]));
    const t2 = teams.find(t => String(t.id) === String(ids[1]));
    if (!t1 || !t2) return;
    const sport = t1.sport || t2.sport || 'football';
    openCreateManualMatchModal(sport, t1.id, t2.id);
  }

  async function deleteSelectedTeams() {
    if (denyWrite()) return;
    if (selectedTeamIds.size === 0) {
      showToast('No teams selected.', 'warning');
      return;
    }
    const count = selectedTeamIds.size;
    if (!confirm(`Are you sure you want to delete ${count} selected team(s)? This action cannot be undone.`)) {
      return;
    }

    let teams = Store.get('admin_teams', []);
    const idsToDelete = Array.from(selectedTeamIds);
    const namesToDelete = teams
      .filter(t => selectedTeamIds.has(String(t.id)))
      .map(t => t.name)
      .filter(Boolean);

    teams = teams.filter(t => !selectedTeamIds.has(String(t.id)));
    Store.set('admin_teams', teams);
    selectedTeamIds.clear();
    updateSelectedTeamsToolbar();

    try {
      await fetch('../api/matches.php?action=delete_team', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ team_ids: idsToDelete, team_names: namesToDelete })
      });
      showToast(`${count} team(s) deleted successfully.`, 'success');
    } catch (e) {
      showToast(`${count} team(s) deleted locally.`, 'info');
    }

    renderTeamsView();
  }

  const TEAM_PAGE_SIZE = 24;
  let teamVisibleCount = 24;

  function loadMoreTeams() {
    teamVisibleCount += TEAM_PAGE_SIZE;
    renderTeamsView();
  }

  function showAllTeams() {
    teamVisibleCount = 999999;
    renderTeamsView();
  }

  function setTeamSportFilter(slug) {
    teamSportFilter = slug;
    teamVisibleCount = TEAM_PAGE_SIZE;
    renderTeamSportFilters();
    renderTeamsView();
  }

  function filterTeamTable(val) {
    teamSearchQuery = (val || '').trim().toLowerCase();
    teamVisibleCount = TEAM_PAGE_SIZE;
    renderTeamsView();
  }

  function renderTeamSportFilters() {
    const el = document.getElementById('teamSportFilterPills');
    if (!el) return;
    const allTeams = (cachedDbTeams && cachedDbTeams.length) ? cachedDbTeams : Store.get('admin_teams', []);
    el.innerHTML = ADMIN_SPORTS.map(s => {
      const count = s.slug === 'all'
        ? allTeams.length
        : allTeams.filter(t => (t.sport || 'football') === s.slug).length;
      if (s.slug !== 'all' && count === 0 && teamSportFilter !== s.slug) {
        return '';
      }
      return `<button type="button" class="filter-pill ${teamSportFilter === s.slug ? 'active' : ''}" onclick="AdminApp.setTeamSportFilter('${s.slug}')">
        <i class="fa-solid fa-${s.icon}"></i> ${s.name} <span class="badge ${teamSportFilter === s.slug ? 'badge-primary' : 'badge-gray'}" style="margin-left:4px;padding:1px 5px;font-size:8.5px;">${count}</span>
      </button>`;
    }).join('');
  }

  function renderTeamsView() {
    renderTeamSportFilters();
    const allTeams = (cachedDbTeams && cachedDbTeams.length) ? cachedDbTeams : Store.get('admin_teams', []);
    const container = document.getElementById('teamCardsGrid');
    if (!container) return;

    if (!allTeams.length) {
      container.innerHTML = `<div class="card-panel" style="text-align:center;padding:48px 20px;color:var(--text-dim);">
        <i class="fa-solid fa-shield-halved" style="font-size:36px;color:var(--text-muted);margin-bottom:12px;display:block;"></i>
        <h4 style="color:#fff;margin-bottom:6px;">No Custom Teams Registered</h4>
        <p style="font-size:12px;max-width:380px;margin:0 auto 16px;">Add custom clubs with emblems and abbreviations to schedule manual matches.</p>
        <button class="btn btn-primary" onclick="AdminApp.openAddTeamModal()"><i class="fa-solid fa-plus"></i> Add First Team</button>
      </div>`;
      updateSelectedTeamsToolbar();
      return;
    }

    let filtered = allTeams;
    if (teamSportFilter !== 'all') {
      filtered = filtered.filter(t => (t.sport || 'football') === teamSportFilter);
    }
    if (teamSearchQuery) {
      filtered = filtered.filter(t => 
        (t.name && t.name.toLowerCase().includes(teamSearchQuery)) ||
        (t.short && t.short.toLowerCase().includes(teamSearchQuery)) ||
        (t.league && t.league.toLowerCase().includes(teamSearchQuery)) ||
        (t.country && t.country.toLowerCase().includes(teamSearchQuery))
      );
    }

    if (!filtered.length) {
      container.innerHTML = `<div class="card-panel" style="text-align:center;padding:40px;color:var(--text-dim);">
        <i class="fa-solid fa-magnifying-glass" style="font-size:26px;color:var(--text-muted);margin-bottom:10px;display:block;"></i>
        No teams found matching your filters.
      </div>`;
      updateSelectedTeamsToolbar();
      return;
    }

    const totalFiltered = filtered.length;
    const pageTeams = filtered.slice(0, teamVisibleCount);

    // Determine sports to show from pageTeams
    const presentSports = new Set(pageTeams.map(t => t.sport || 'football'));
    let sportsToShow = ADMIN_SPORTS.filter(s => s.slug !== 'all' && presentSports.has(s.slug)).map(s => s.slug);
    presentSports.forEach(sp => {
      if (!sportsToShow.includes(sp)) sportsToShow.push(sp);
    });

    const groupsHtml = sportsToShow.map(sportSlug => {
      const sportTeams = pageTeams.filter(t => (t.sport || 'football') === sportSlug);
      if (!sportTeams.length) return '';

      const meta = getSportMeta(sportSlug);

      const cardsHtml = sportTeams.map(t => {
        let emblemHtml = '';
        if (t.logo_url) {
          const src = (t.logo_url.startsWith('http://') || t.logo_url.startsWith('https://')) ? t.logo_url : `../${t.logo_url}`;
          emblemHtml = `<img src="${esc(src)}" alt="${esc(t.name)}" class="team-emblem-img-sm" style="width:48px;height:48px;max-width:48px;max-height:48px;object-fit:contain;border-radius:6px;background:rgba(255,255,255,0.06);padding:2px;">`;
        } else if (t.sport === 'football') {
          emblemHtml = generateTeamEmblemSvg(t.name, t.short, t.sport, t.shape, t.primaryColor, t.secondaryColor);
        } else {
          emblemHtml = `<div style="width:48px;height:48px;border-radius:8px;background:${t.primaryColor || '#0ab646'};color:${t.secondaryColor || '#fff'};display:grid;place-items:center;font-family:var(--font-display);font-weight:800;font-size:14px;box-shadow:0 2px 8px rgba(0,0,0,0.3);">${esc(t.short || t.name.substring(0,3).toUpperCase())}</div>`;
        }

        const isSelected = selectedTeamIds.has(String(t.id));
        const cardBg = isSelected ? 'rgba(10, 182, 70, 0.08)' : 'var(--bg-card)';
        const cardBorder = isSelected ? 'var(--primary)' : 'var(--border)';

        return `
          <div class="card-panel" style="display:flex;align-items:center;gap:14px;position:relative;background:${cardBg};border:1px solid ${cardBorder};border-radius:12px;padding:14px 16px;transition:all 0.2s ease;">
            <div style="display:flex;align-items:center;gap:12px;flex-shrink:0;">
              <input type="checkbox" class="team-checkbox" data-team-id="${esc(t.id)}" data-team-name="${esc(t.name)}" ${isSelected ? 'checked' : ''} onchange="AdminApp.onTeamCheckChange(this)" style="width:17px;height:17px;accent-color:var(--primary);cursor:pointer;" title="Select team">
              <div class="emblem-badge-wrap" style="width:52px;height:52px;display:grid;place-items:center;flex-shrink:0;">
                ${emblemHtml}
              </div>
            </div>
            <div style="flex:1;min-width:0;">
              <div style="display:flex;align-items:center;gap:6px;margin-bottom:3px;">
                <h4 style="font-family:var(--font-display);font-size:13.5px;font-weight:700;color:#fff;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${esc(t.name)}</h4>
                <span class="badge badge-purple" style="font-family:monospace;font-size:9.5px;padding:2px 6px;">${esc(t.short || 'TM')}</span>
              </div>
              <div style="font-size:11px;color:var(--text-dim);display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                <span>${esc(t.league || 'League')}</span>
                ${t.country ? `&middot; <span>${esc(t.country)}</span>` : ''}
              </div>
              <div style="margin-top:6px;display:flex;gap:5px;flex-wrap:wrap;align-items:center;">
                <span class="badge badge-gray" style="font-size:9px;padding:1px 6px;">
                  <i class="fa-solid fa-${meta.icon}"></i> ${esc(meta.name)}
                </span>
                ${t.logo_url ? '<span class="badge badge-success" style="font-size:9px;padding:1px 6px;"><i class="fa-solid fa-image"></i> Custom Emblem</span>' : ''}
              </div>
            </div>
            <div style="display:flex;gap:6px;flex-shrink:0;">
              <button class="action-btn" onclick="AdminApp.openCreateManualMatchForTeam('${esc(t.id)}')" title="Schedule Match for ${esc(t.name)}" style="color:#10b981;border:1px solid rgba(16,185,129,0.3);border-radius:6px;padding:7px 10px;">
                <i class="fa-solid fa-calendar-plus"></i>
              </button>
              <button class="action-btn" onclick="AdminApp.openEditTeamModal('${esc(t.id)}')" title="Edit Team & Emblem" style="color:#38bdf8;border:1px solid rgba(56,189,248,0.25);border-radius:6px;padding:7px 10px;">
                <i class="fa-solid fa-pen-to-square"></i>
              </button>
              <button class="action-btn decline" onclick="AdminApp.deleteTeam('${esc(t.id)}')" title="Delete Team" style="border-radius:6px;padding:7px 10px;">
                <i class="fa-solid fa-trash-can"></i>
              </button>
            </div>
          </div>
        `;
      }).join('');

      return `
        <div class="team-sport-group" style="margin-bottom:28px;">
          <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 18px;background:rgba(255,255,255,0.02);border:1px solid var(--border);border-left:4px solid var(--primary);border-radius:10px;margin-bottom:14px;">
            <div style="display:flex;align-items:center;gap:12px;">
              <div style="width:36px;height:36px;border-radius:8px;background:rgba(10,182,70,0.15);color:var(--primary);display:grid;place-items:center;font-size:15px;">
                <i class="fa-solid fa-${meta.icon}"></i>
              </div>
              <div>
                <h3 style="font-family:var(--font-display);font-size:15px;color:#fff;margin:0;display:flex;align-items:center;gap:8px;">
                  ${esc(meta.name)}
                  <span class="badge badge-primary" style="font-size:10px;padding:2px 8px;">${sportTeams.length}</span>
                </h3>
                <span style="font-size:11px;color:var(--text-dim);">Registered clubs & teams</span>
              </div>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="AdminApp.openAddTeamModal('${esc(sportSlug)}')">
              <i class="fa-solid fa-plus"></i> Add ${esc(meta.name)} Team
            </button>
          </div>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;">
            ${cardsHtml}
          </div>
        </div>
      `;
    }).join('');

    let loadMoreHtml = '';
    if (totalFiltered > pageTeams.length) {
      const remaining = totalFiltered - pageTeams.length;
      loadMoreHtml = `
        <div style="text-align:center;padding:24px 0 12px;display:flex;align-items:center;justify-content:center;gap:12px;flex-wrap:wrap;">
          <span style="font-size:12.5px;color:var(--text-dim);">Showing <b>${pageTeams.length}</b> of <b>${totalFiltered}</b> teams</span>
          <button class="btn btn-primary" onclick="AdminApp.loadMoreTeams()" style="padding:9px 20px;">
            <i class="fa-solid fa-angles-down"></i> Load More Teams (+${Math.min(TEAM_PAGE_SIZE, remaining)})
          </button>
          <button class="btn btn-secondary" onclick="AdminApp.showAllTeams()" style="padding:9px 16px;">
            Show All (${totalFiltered})
          </button>
        </div>
      `;
    } else {
      loadMoreHtml = `
        <div style="text-align:center;padding:16px 0;font-size:12px;color:var(--text-dim);">
          Showing all <b>${totalFiltered}</b> teams
        </div>
      `;
    }

    container.innerHTML = groupsHtml + loadMoreHtml;
    updateSelectedTeamsToolbar();
  }

  // 11. Import API Matches View (Simulated Live Sports API Server)
  // Fixtures are generated relative to today so the day filters always have data
  const API_FIXTURES = [
    ['EXT-9901', 'football', 'UEFA Champions League', 'Manchester City', 'Inter Milan', 0, '20:00', [1.60, 4.20, 5.50]],
    ['EXT-9902', 'football', 'Spanish La Liga', 'Atletico Madrid', 'Sevilla', 0, '18:30', [1.75, 3.60, 4.80]],
    ['EXT-9903', 'basketball', 'NBA', 'Golden State Warriors', 'LA Lakers', 1, '02:30', [1.90, 0, 1.90]],
    ['EXT-9904', 'football', 'German Bundesliga', 'Bayer Leverkusen', 'RB Leipzig', 1, '15:30', [2.10, 3.50, 3.40]],
    ['EXT-9905', 'tennis', 'ATP Paris', 'C. Alcaraz', 'D. Medvedev', 1, '13:00', [1.65, 0, 2.25]],
    ['EXT-9906', 'football', 'English Premier League', 'Arsenal', 'Chelsea', 2, '17:30', [1.95, 3.40, 3.90]],
    ['EXT-9907', 'football', 'Italian Serie A', 'Juventus', 'AC Milan', 2, '20:45', [2.30, 3.10, 3.20]],
    ['EXT-9908', 'basketball', 'NBA', 'Boston Celtics', 'Miami Heat', 3, '01:00', [1.55, 0, 2.45]],
    ['EXT-9909', 'football', 'French Ligue 1', 'PSG', 'Marseille', 3, '21:00', [1.45, 4.50, 6.80]],
    ['EXT-9910', 'football', 'Ghana Premier League', 'Asante Kotoko', 'Hearts of Oak', 5, '15:00', [2.20, 3.00, 3.30]],
    ['EXT-9911', 'tennis', 'ATP Finals', 'J. Sinner', 'N. Djokovic', 6, '14:00', [1.85, 0, 1.95]]
  ].map(f => {
    const [hh, mm] = f[6].split(':').map(Number);
    const ts = startOfDay(Date.now()) + f[5] * DAY + (hh * 60 + mm) * 60000;
    return { id: f[0], sport: f[1], league: f[2], home: f[3], away: f[4], kickoffTs: ts, odds: f[7] };
  });
  const fmtKick = ts => new Date(ts).toLocaleString('en-GB', { timeZone: 'Africa/Accra', day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit', hour12: false }) + ' GMT';

  // 11. IMPORT API MATCHES VIEW (Connected directly to API-Sports & Live Platform)
  let apiViewFilter = 'all'; // 'all', 'live', 'upcoming', 'discover', 'feed'
  let apiSearchQuery = '';
  let apiMatchesData = { matches: [], live: [], upcoming: [], finished: [], total: 0, live_count: 0, upcoming_count: 0 };
  let discoveredApiFixtures = [];
  let selectedApiFixtureIds = new Set();

  function setApiViewFilter(f, btn) {
    apiViewFilter = f;
    document.querySelectorAll('#apiFilterPills .pill-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    else {
      const targetBtn = document.getElementById(
        f === 'live' ? 'btnApiFilterLive' : 
        (f === 'upcoming' ? 'btnApiFilterUpcoming' : 
        (f === 'discover' ? 'btnApiFilterDiscover' : 
        (f === 'feed' ? 'btnApiFilterFeed' : 'btnApiFilterAll')))
      );
      if (targetBtn) targetBtn.classList.add('active');
    }

    const discCtrl = document.getElementById('apiDiscoveryControls');
    if (discCtrl) {
      discCtrl.style.display = (f === 'discover') ? 'block' : 'none';
    }

    if (f === 'discover') {
      if (!discoveredApiFixtures.length) {
        discoverApiMatches();
      } else {
        renderDiscoveredApiFixtures();
      }
      return;
    }

    renderImportApiView();
  }

  function filterApiTable(q) {
    apiSearchQuery = (q || '').toLowerCase().trim();
    if (apiViewFilter === 'discover') {
      renderDiscoveredApiFixtures();
    } else {
      renderApiMatchesRows();
    }
  }

  async function discoverApiMatches() {
    const btn = document.getElementById('btnFetchDiscovery');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Discovering...';
    }

    const tbody = document.getElementById('apiMatchesTableBody');
    if (tbody) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-dim);"><i class="fa-solid fa-spinner fa-spin" style="font-size:24px;margin-bottom:8px;display:block;color:var(--primary);"></i> Connecting to v3.football.api-sports.io and discovering fixtures...</td></tr>`;
    }

    const dateVal = document.getElementById('apiDiscoverDateSelect')?.value || 'today';
    const leagueVal = document.getElementById('apiDiscoverLeagueSelect')?.value || '0';
    const leagueParam = (leagueVal && leagueVal !== '0') ? `&league_id=${encodeURIComponent(leagueVal)}` : '';

    try {
      const res = await fetch(`../api/matches.php?action=fetch_api_discovery&date=${encodeURIComponent(dateVal)}${leagueParam}`, { cache: 'no-store' });
      const rawText = await res.text();
      let data = null;
      try { data = JSON.parse(rawText); } catch (e) {
        console.error('Non-JSON response in discovery:', rawText);
        throw new Error('API server returned unexpected format.');
      }
      if (data && data.ok && Array.isArray(data.fixtures)) {
        discoveredApiFixtures = data.fixtures;
        selectedApiFixtureIds.clear();
        updateSelectedApiUi();
        const pillDisc = document.getElementById('pillDiscoverApiCnt');
        if (pillDisc) pillDisc.textContent = data.fixtures.length;
        renderDiscoveredApiFixtures();
        showToast(`Discovered ${data.fixtures.length} external fixtures for ${data.date}!`, 'success');
      } else {
        if (tbody) {
          tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:34px;color:var(--text-dim);"><i class="fa-solid fa-triangle-exclamation" style="font-size:24px;margin-bottom:8px;display:block;color:#f59e0b;"></i> ${(data && (data.error || data.msg)) || 'No fixtures found for selected date and league.'}</td></tr>`;
        }
      }
    } catch (e) {
      if (tbody) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-dim);">Error fetching external discovery feed: ${esc(e.message || 'Service unavailable')}</td></tr>`;
      }
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  function toggleSelectAllApiFixtures(checked) {
    discoveredApiFixtures.forEach(f => {
      if (!f.already_imported) {
        if (checked) selectedApiFixtureIds.add(String(f.fixture_id));
        else selectedApiFixtureIds.delete(String(f.fixture_id));
      }
    });
    document.querySelectorAll('.api-fix-cb:not(:disabled)').forEach(cb => {
      cb.checked = checked;
    });
    updateSelectedApiUi();
  }

  function toggleSelectApiFixture(id, checked) {
    if (checked) selectedApiFixtureIds.add(String(id));
    else selectedApiFixtureIds.delete(String(id));
    updateSelectedApiUi();
  }

  function updateSelectedApiUi() {
    const lbl = document.getElementById('lblSelectedApiCount');
    if (lbl) lbl.textContent = `Selected: ${selectedApiFixtureIds.size} matches`;
    const btn = document.getElementById('btnImportSelectedApi');
    if (btn) btn.disabled = (selectedApiFixtureIds.size === 0);
  }

  function renderDiscoveredApiFixtures() {
    const tbody = document.getElementById('apiMatchesTableBody');
    if (!tbody) return;

    let list = discoveredApiFixtures || [];
    if (apiSearchQuery) {
      list = list.filter(m => 
        (m.home && m.home.toLowerCase().includes(apiSearchQuery)) ||
        (m.away && m.away.toLowerCase().includes(apiSearchQuery)) ||
        (m.league && m.league.toLowerCase().includes(apiSearchQuery)) ||
        String(m.fixture_id).includes(apiSearchQuery)
      );
    }

    if (!list.length) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-dim);">No discovered fixtures found matching your query. Click "Discover Fixtures" above.</td></tr>`;
      return;
    }

    tbody.innerHTML = list.map(f => {
      const isImp = !!f.already_imported;
      const isSel = selectedApiFixtureIds.has(String(f.fixture_id));
      const homeLogo = f.home_logo ? `<img src="${esc(f.home_logo)}" alt="" style="width:20px;height:20px;object-fit:contain;margin-right:6px;vertical-align:middle;border-radius:3px;">` : '';
      const awayLogo = f.away_logo ? `<img src="${esc(f.away_logo)}" alt="" style="width:20px;height:20px;object-fit:contain;margin-left:6px;vertical-align:middle;border-radius:3px;">` : '';
      const leagueLogo = f.league_logo ? `<img src="${esc(f.league_logo)}" alt="" style="width:16px;height:16px;object-fit:contain;margin-right:5px;vertical-align:middle;border-radius:2px;">` : '';

      return `
        <tr style="${isImp ? 'opacity:0.75;background:rgba(255,255,255,0.01);' : ''}">
          <td style="width:40px;text-align:center;">
            ${isImp ? `<i class="fa-solid fa-check" style="color:#10b981;" title="Already Imported"></i>` : `<input type="checkbox" class="api-fix-cb" value="${esc(f.fixture_id)}" ${isSel ? 'checked' : ''} onchange="AdminApp.toggleSelectApiFixture('${esc(f.fixture_id)}', this.checked)">`}
          </td>
          <td>
            <span class="badge ${f.status === 'FT' ? 'badge-gray' : (f.status === 'NS' ? 'badge-info' : 'badge-danger')}">
              ${esc(f.status || 'NS')} ${f.elapsed ? f.elapsed + "'" : ''}
            </span>
          </td>
          <td>
            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:4px;">
              <span style="font-weight:600;color:#fff;">${homeLogo}${esc(f.home)}</span>
              <span style="color:var(--text-dim);margin:0 6px;">vs</span>
              <span style="font-weight:600;color:#fff;">${esc(f.away)}${awayLogo}</span>
            </div>
            <div style="font-size:10px;color:var(--text-dim);margin-top:2px;font-family:monospace;">Fixture ID: #${esc(f.fixture_id)}</div>
          </td>
          <td>
            <span class="badge badge-purple" style="font-size:11px;">${leagueLogo}${esc(f.league)} (${esc(f.country)})</span>
          </td>
          <td style="font-size:12px;color:var(--text-dim);">
            ${esc(f.kickoff_formatted || f.kickoff_at)}
          </td>
          <td>
            <span class="badge badge-gray num" style="font-size:11px;">Balanced Auto 1X2</span>
          </td>
          <td>
            ${isImp 
              ? `<span class="badge badge-success" style="font-size:11px;"><i class="fa-solid fa-circle-check"></i> Imported (#${f.match_id})</span>`
              : `<span class="badge badge-gray" style="font-size:11px;">Not Imported</span>`}
          </td>
          <td>
            ${isImp
              ? `<button class="btn btn-secondary btn-sm" onclick="AdminApp.goToMatchSchedule('${f.match_id}')" style="padding:3px 8px;font-size:11px;"><i class="fa-solid fa-arrow-right"></i> View</button>`
              : `<button class="btn btn-success btn-sm" onclick="AdminApp.importSingleDiscoveredFixture('${esc(f.fixture_id)}')" style="padding:3px 8px;font-size:11px;background:#059669;border-color:#059669;color:#fff;"><i class="fa-solid fa-plus"></i> Import</button>`}
          </td>
        </tr>
      `;
    }).join('');
  }

  async function importSingleDiscoveredFixture(fixId) {
    showToast('Importing fixture into database...', 'info');
    try {
      const res = await fetch('../api/matches.php?action=import_single_api_fixture', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ fixture_id: fixId })
      });
      const rawText = await res.text();
      let data = null;
      try { data = JSON.parse(rawText); } catch (e) {
        throw new Error('API server returned unexpected format.');
      }
      if (data && data.ok) {
        showToast(data.msg || 'Fixture successfully imported to database!', 'success');
        const item = discoveredApiFixtures.find(x => String(x.fixture_id) === String(fixId));
        if (item) {
          item.already_imported = true;
          item.match_id = data.match_id;
        }
        selectedApiFixtureIds.delete(String(fixId));
        updateSelectedApiUi();
        renderDiscoveredApiFixtures();
        await syncDbMatchesAndTeams();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to import fixture.', 'error');
      }
    } catch (e) {
      showToast('Error importing fixture' + (e.message ? ': ' + e.message : '.'), 'error');
    }
  }

  async function importSelectedApiFixtures() {
    const ids = Array.from(selectedApiFixtureIds);
    if (!ids.length) {
      showToast('Please select at least 1 match checkbox to import.', 'warning');
      return;
    }

    const btn = document.getElementById('btnImportSelectedApi');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Importing ${ids.length} matches...`;
    }

    showToast(`Importing ${ids.length} selected matches into database...`, 'info');
    try {
      const res = await fetch('../api/matches.php?action=import_selected_api_fixtures', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          fixture_ids: ids,
          fixtures_cache: discoveredApiFixtures
        })
      });
      const rawText = await res.text();
      let data = null;
      try { data = JSON.parse(rawText); } catch (e) {
        throw new Error('API server returned unexpected format.');
      }
      if (data && data.ok) {
        showToast(data.msg || `Successfully imported ${data.imported_count} matches!`, 'success');
        ids.forEach(id => {
          const item = discoveredApiFixtures.find(x => String(x.fixture_id) === String(id));
          if (item) item.already_imported = true;
        });
        selectedApiFixtureIds.clear();
        updateSelectedApiUi();
        renderDiscoveredApiFixtures();

        await syncDbMatchesAndTeams();
        navigateTo('schedule');
        schedSourceFilter = 'all';
        schedSportFilter = 'all';
        const pillAll = document.getElementById('pillSrcAll');
        if (pillAll) {
          document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
          pillAll.classList.add('active');
        }
        renderSchedSportFilters();
        renderScheduleView();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to import selected matches.', 'error');
      }
    } catch (err) {
      showToast('Error communicating with API service' + (err.message ? ': ' + err.message : '.'), 'error');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  async function renderImportApiView() {
    const tbody = document.getElementById('apiMatchesTableBody');
    if (!tbody) return;

    if (apiViewFilter === 'feed') {
      await renderApiFeedMode();
      return;
    }

    try {
      const res = await fetch('../api/matches.php?action=list_api_matches', { cache: 'no-store' });
      const rawText = await res.text();
      let data = null;
      try { data = JSON.parse(rawText); } catch (e) {}
      if (data && data.ok) {
        apiMatchesData = data;

        // Update KPI summary cards
        const liveCntEl = document.getElementById('kpiApiLiveCnt');
        if (liveCntEl) liveCntEl.innerHTML = `${data.live_count} <span style="font-size:11px;font-weight:normal;color:var(--text-dim);">in-play</span>`;
        const upCntEl = document.getElementById('kpiApiUpcomingCnt');
        if (upCntEl) upCntEl.textContent = data.upcoming_count;
        const totCntEl = document.getElementById('kpiApiTotalCnt');
        if (totCntEl) totCntEl.textContent = data.total;

        // Update pill counts
        const pillAll = document.getElementById('pillAllApiCnt');
        if (pillAll) pillAll.textContent = data.total;
        const pillLive = document.getElementById('pillLiveApiCnt');
        if (pillLive) pillLive.textContent = data.live_count;
        const pillUp = document.getElementById('pillUpcomingApiCnt');
        if (pillUp) pillUp.textContent = data.upcoming_count;

        renderApiMatchesRows();
      } else {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-dim);">Could not load API matches.</td></tr>`;
      }
    } catch (err) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-dim);">Error connecting to API matches database.</td></tr>`;
    }
  }

  function renderApiMatchesRows() {
    const tbody = document.getElementById('apiMatchesTableBody');
    if (!tbody) return;

    let list = [];
    if (apiViewFilter === 'live') {
      list = apiMatchesData.live || [];
    } else if (apiViewFilter === 'upcoming') {
      list = apiMatchesData.upcoming || [];
    } else {
      list = apiMatchesData.matches || [];
    }

    if (apiSearchQuery) {
      list = list.filter(m => 
        (m.home && m.home.toLowerCase().includes(apiSearchQuery)) ||
        (m.away && m.away.toLowerCase().includes(apiSearchQuery)) ||
        (m.league && m.league.toLowerCase().includes(apiSearchQuery)) ||
        String(m.id).includes(apiSearchQuery) ||
        (m.api_fixture_id && String(m.api_fixture_id).includes(apiSearchQuery))
      );
    }

    if (!list.length) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:40px 20px;color:var(--text-dim);">
        <i class="fa-solid fa-cloud-arrow-down" style="font-size:32px;margin-bottom:12px;opacity:0.4;display:block;"></i>
        No API matches found matching this view.<br>
        <span style="font-size:12px;">Click <b>"Pull 30 API Games (2 Days Ahead)"</b> or <b>"Import Live API Games"</b> above to import games with 1 click.</span>
      </td></tr>`;
      return;
    }

    tbody.innerHTML = list.map(m => {
      const isLive = m.status === 'live';
      const isFT = m.status === 'finished';
      const isUpcoming = m.status === 'scheduled';
      
      const homeLogo = m.home_logo ? `<img src="${esc(m.home_logo)}" alt="" style="width:20px;height:20px;object-fit:contain;margin-right:6px;vertical-align:middle;border-radius:3px;">` : '';
      const awayLogo = m.away_logo ? `<img src="${esc(m.away_logo)}" alt="" style="width:20px;height:20px;object-fit:contain;margin-left:6px;vertical-align:middle;border-radius:3px;">` : '';

      const scoreHtml = isLive 
        ? `<span style="background:#dc2626;color:#fff;font-weight:700;padding:2px 8px;border-radius:4px;margin:0 8px;letter-spacing:1px;font-size:13px;display:inline-block;">${m.score_home} - ${m.score_away}</span>`
        : (isFT ? `<span style="background:#374151;color:#fff;font-weight:700;padding:2px 8px;border-radius:4px;margin:0 8px;letter-spacing:1px;font-size:13px;display:inline-block;">${m.score_home} - ${m.score_away}</span>` : '<span style="color:var(--text-dim);margin:0 8px;">vs</span>');

      const statusBadge = isLive
        ? `<span class="badge" style="background:#dc2626;color:#fff;font-weight:700;animation:pulse 1.5s infinite;"><i class="fa-solid fa-tower-broadcast"></i> LIVE ${m.clock_minutes}' ${m.period ? '(' + esc(m.period) + ')' : ''}</span>`
        : (isFT ? `<span class="badge badge-gray"><i class="fa-solid fa-flag-checkered"></i> FT</span>` : `<span class="badge badge-info"><i class="fa-solid fa-calendar-days"></i> UPCOMING</span>`);

      const odds1 = (m.odds && m.odds['1']) ? Number(m.odds['1']).toFixed(2) : '-';
      const oddsX = (m.odds && m.odds['X']) ? Number(m.odds['X']).toFixed(2) : '-';
      const odds2 = (m.odds && m.odds['2']) ? Number(m.odds['2']).toFixed(2) : '-';

      let kickoffFormatted = '-';
      if (m.kickoff_at || m.kickoff_ts) {
        const kd = new Date(m.kickoff_ts || String(m.kickoff_at).trim().replace(' ', 'T') + (String(m.kickoff_at).includes('Z') ? '' : 'Z'));
        const kDate = kd.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', month: 'short', day: '2-digit' });
        const kTime = kd.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false });
        kickoffFormatted = `${kDate} ${kTime} GMT`;
      }

      return `
        <tr>
          <td>
            <span class="badge badge-purple" style="font-family:monospace;font-size:11px;">#${m.id}</span>
            ${m.api_fixture_id ? `<div style="font-size:10px;color:var(--text-dim);margin-top:2px;">Ext: ${esc(m.api_fixture_id)}</div>` : ''}
          </td>
          <td>${statusBadge}</td>
          <td>
            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:2px;">
              <span style="font-weight:600;color:#fff;">${homeLogo}${esc(m.home)}</span>
              ${scoreHtml}
              <span style="font-weight:600;color:#fff;">${esc(m.away)}${awayLogo}</span>
            </div>
          </td>
          <td><span class="badge badge-info" style="font-size:11px;"><i class="fa-solid fa-trophy"></i> ${esc(m.league)}</span></td>
          <td style="font-size:12px;color:var(--text-dim);">${esc(kickoffFormatted)}</td>
          <td>
            <span class="badge badge-gray num" style="font-size:11px;">1: ${odds1} &middot; X: ${oddsX} &middot; 2: ${odds2}</span>
          </td>
          <td>
            <span class="badge badge-success" style="font-size:11px;">
              <i class="fa-solid fa-circle-check"></i> Imported to Site
            </span>
          </td>
          <td>
            <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
              <button class="btn btn-sm btn-secondary" onclick="AdminApp.goToMatchSchedule('${m.id}')" title="View / Control in Schedule & Clock">
                <i class="fa-solid fa-clock"></i> Schedule
              </button>
              ${isLive ? `
                <button class="btn btn-sm btn-success" onclick="AdminApp.quickAddGoal('${m.id}', 'home')" title="Add +1 Goal (Home)" style="padding:4px 7px;">
                  <i class="fa-solid fa-futbol"></i> +H
                </button>
                <button class="btn btn-sm btn-success" onclick="AdminApp.quickAddGoal('${m.id}', 'away')" title="Add +1 Goal (Away)" style="padding:4px 7px;">
                  <i class="fa-solid fa-futbol"></i> +A
                </button>
              ` : ''}
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  async function renderApiFeedMode() {
    const tbody = document.getElementById('apiMatchesTableBody');
    if (!tbody) return;

    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-dim);"><i class="fa-solid fa-spinner fa-spin" style="font-size:24px;margin-bottom:8px;display:block;"></i> Fetching live external feed from v3.football.api-sports.io...</td></tr>`;

    try {
      // Sync fresh live matches directly from API-Sports
      const pullRes = await fetch('../api/matches.php?action=pull_live_api_sports&limit=15', { cache: 'no-store' });
      const pullText = await pullRes.text();
      let pullData = null;
      try { pullData = JSON.parse(pullText); } catch(e) {}
      
      // Fetch updated list from database
      const updatedListRes = await fetch('../api/matches.php?action=list_api_matches', { cache: 'no-store' });
      const updatedText = await updatedListRes.text();
      let updatedData = null;
      try { updatedData = JSON.parse(updatedText); } catch(e) {}
      if (updatedData && updatedData.ok) {
        apiMatchesData = updatedData;
        setApiViewFilter('live');
        showToast('Live external fixtures refreshed & imported from API-Sports!', 'success');
      }
    } catch (e) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-dim);">Failed to connect to API-Sports external feed.</td></tr>`;
    }
  }

  async function pullLiveApiGames() {
    const btn = document.getElementById('btnPullLiveApiDirect');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Importing Live Games...';
    }
    showToast('Connecting to API-Sports to import active in-play matches...', 'info');
    try {
      const res = await fetch('../api/matches.php?action=pull_live_api_sports&limit=10', { cache: 'no-store' });
      const rawText = await res.text();
      let data = null;
      try {
        data = JSON.parse(rawText);
      } catch (jsonErr) {
        console.error('Non-JSON response from API sync:', rawText);
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = rawText;
        const cleanMsg = tempDiv.textContent.trim().replace(/\s+/g, ' ');
        throw new Error(cleanMsg ? (cleanMsg.length > 100 ? cleanMsg.substring(0, 97) + '...' : cleanMsg) : `Server returned HTML/text error (HTTP ${res.status})`);
      }

      if (data && data.ok) {
        showToast(data.msg || `Successfully synced ${data.total} live API matches!`, 'success');
        await syncDbMatchesAndTeams();
        setApiViewFilter('live');
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to pull live API matches.', 'error');
      }
    } catch (err) {
      showToast('API-Sports Service' + (err && err.message ? ': ' + err.message : ''), 'error');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  async function syncLiveApiScores() {
    const btn = document.getElementById('btnSyncApiScores');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Syncing Scores...';
    }
    try {
      const res = await fetch('../api/matches.php?action=sync_live_api', { cache: 'no-store' });
      const rawText = await res.text();
      let data = null;
      try {
        data = JSON.parse(rawText);
      } catch (e) {
        throw new Error('Invalid server response');
      }
      showToast(data.msg || 'Live API scores, clocks, and settlements synchronized!', 'success');
      await syncDbMatchesAndTeams();
      if (currentView === 'import-api') renderImportApiView();
      else if (currentView === 'live') renderLiveMatchesView();
      else if (currentView === 'schedule') renderScheduleView();
    } catch (err) {
      showToast('Failed to sync live API scores' + (err && err.message ? ': ' + err.message : ''), 'error');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  async function toggleOddsLockDb(matchId) {
    if (denyWrite()) return;
    try {
      const res = await fetch('../api/matches.php?action=toggle_odds_lock', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ match_id: matchId })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(`Match odds are now ${data.is_odds_locked ? 'LOCKED' : 'UNLOCKED'}.`, 'success');
        await syncDbMatchesAndTeams();
        if (currentView === 'schedule') renderScheduleView();
        else if (currentView === 'live') renderLiveMatchesView();
        else if (currentView === 'import-api') renderImportApiView();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to toggle odds lock.', 'error');
      }
    } catch (e) {
      showToast('Error toggling odds lock', 'error');
    }
  }

  async function toggleCashoutLockDb(matchId) {
    if (denyWrite()) return;
    try {
      const res = await fetch('../api/matches.php?action=toggle_cashout_lock', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ match_id: matchId })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(`Match cashout is now ${data.is_cashout_locked ? 'LOCKED' : 'UNLOCKED'}.`, 'success');
        await syncDbMatchesAndTeams();
        if (currentView === 'schedule') renderScheduleView();
        else if (currentView === 'live') renderLiveMatchesView();
        else if (currentView === 'import-api') renderImportApiView();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to toggle cashout lock.', 'error');
      }
    } catch (e) {
      showToast('Error toggling cashout lock', 'error');
    }
  }

  async function importSingleApiFixture(fixtureId) {
    if (denyWrite()) return;
    showToast(`Importing fixture #${fixtureId} to platform...`, 'info');
    try {
      const res = await fetch('../api/matches.php?action=import_single_api_fixture', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ fixture_id: fixtureId })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || 'Fixture successfully imported to database!', 'success');
        await syncDbMatchesAndTeams();
        renderImportApiView();
      } else {
        showToast((data && data.error) || 'Failed to import fixture.', 'error');
      }
    } catch (err) {
      showToast('Error importing fixture.', 'error');
    }
  }

  function goToMatchSchedule(matchId) {
    navigateTo('schedule');
    setTimeout(() => {
      const row = document.querySelector(`tr[data-match-id="${matchId}"]`) || document.getElementById(`sched-row-${matchId}`);
      if (row) {
        row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        row.style.outline = '2px solid var(--primary)';
        setTimeout(() => row.style.outline = '', 3000);
      }
    }, 250);
  }

  // 12. Match Schedule & Clock View (Creates matches ONLY from manually created teams, unified table)
  // ----- Kick-off helpers: every match carries a real timestamp (kickoffTs) -----
  function parseKickoffString(str) {
    const txt = String(str || '');
    const t = txt.match(/(\d{1,2}):(\d{2})/);
    const hh = t ? +t[1] : 18, mm = t ? +t[2] : 0;
    let base = startOfDay(Date.now());
    if (/tomorrow/i.test(txt)) base += DAY;
    else if (/yesterday/i.test(txt)) base -= DAY;
    else {
      const d = txt.match(/([A-Za-z]{3})[a-z]*\s+(\d{1,2})/);
      if (d) {
        const parsed = new Date(`${d[1]} ${d[2]}, ${new Date().getFullYear()}`).getTime();
        if (!isNaN(parsed)) base = startOfDay(parsed);
      }
    }
    return base + (hh * 60 + mm) * 60000;
  }

  function migrateMatches() {
    const ms = Store.get('admin_matches', []);
    let changed = false;
    ms.forEach(m => {
      if (!m.kickoffTs) { m.kickoffTs = parseKickoffString(m.kickoff); m.kickoff = fmtKick(m.kickoffTs); changed = true; }
    });
    if (changed) Store.set('admin_matches', ms);
  }

  let lastCreatedMatchId = null;
  const toAccraInput = ts => {
    const d = new Date(ts || Date.now());
    const p = n => String(n).padStart(2, '0');
    try {
      const s = d.toLocaleString('en-CA', { timeZone: 'Africa/Accra', hour12: false });
      const match = s.match(/(\d{4})-(\d{2})-(\d{2})[,\s]+(\d{2}):(\d{2})/);
      if (match) return `${match[1]}-${match[2]}-${match[3]}T${match[4]}:${match[5]}`;
    } catch(e) {}
    return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}T${p(d.getHours())}:${p(d.getMinutes())}`;
  };

  const toLocalInput = ts => {
    return toAccraInput(ts);
  };

  function relativeKick(ts, status) {
    if (status === 'live') return 'In play';
    if (status === 'finished') return 'Finished';
    const diff = ts - Date.now();
    const abs = Math.abs(diff), mins = Math.round(abs / 60000);
    const txt = mins < 60 ? `${mins}m` : mins < 1440 ? `${Math.floor(mins / 60)}h ${mins % 60}m` : `${Math.floor(mins / 1440)}d ${Math.floor((mins % 1440) / 60)}h`;
    return diff >= 0 ? `Starts in ${txt}` : `${txt} overdue`;
  }

  // Preset outcome = the final result the director has staged for any match
  function presetOutcome(m) {
    const d = m.director || {};
    const g = d.goalsStaged || [];
    const hasTarget = (d.targetHome !== undefined && d.targetHome !== null && d.targetAway !== undefined && d.targetAway !== null);
    const isSet = g.length > 0 || d.preset === true || hasTarget;
    if (!isSet) return { set: false };
    const gHome = g.reduce((acc, x) => acc + (x.team === 'home' ? (parseInt(x.points, 10) || 1) : 0), 0);
    const gAway = g.reduce((acc, x) => acc + (x.team === 'away' ? (parseInt(x.points, 10) || 1) : 0), 0);
    const home = hasTarget ? parseInt(d.targetHome, 10) : gHome;
    const away = hasTarget ? parseInt(d.targetAway, 10) : gAway;
    return { set: true, home, away, total: home + away, minutes: g.map(x => x.minute),
             label: home > away ? 'Home Win' : (away > home ? 'Away Win' : 'Draw'),
             tone: home > away ? 'success' : (away > home ? 'danger' : 'warning') };
  }

  let schedSportFilter = 'all';
  let schedSearchQuery = '';
  let liveSportFilter = 'all';
  let liveSearchQuery = '';
  let liveViewMode = 'table'; // 'table' or 'cards'

  let isFetchingScheduleDb = false;
  let hasFetchedScheduleFromServer = false;
  async function refreshScheduleFromDb() {
    if (isFetchingScheduleDb) return;
    isFetchingScheduleDb = true;
    const btn = document.getElementById('btnRefreshSchedule');
    if (btn) btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Refreshing...';
    try {
      await fetchMatchesOnlyFromDb();
      renderSchedSportFilters();
      renderScheduleView();
    } catch (e) {
      console.warn('Error refreshing schedule from database:', e);
    } finally {
      isFetchingScheduleDb = false;
      if (btn) btn.innerHTML = '<i class="fa-solid fa-arrows-rotate"></i> Refresh Schedule';
    }
  }

  // Helper: check if a match is upcoming (scheduled, NS, or future kickoff)
  function isMatchUpcoming(m) {
    if (!m) return false;
    const st = (m.status || '').toLowerCase();
    const mst = (m.match_status || '').toUpperCase();
    if (st === 'finished' || st === 'cancelled' || st === 'live' || st === 'ht' || st === 'halftime') return false;
    if (m.clock > 0 || m.clockRunning) return false;
    if (st === 'scheduled' || st === 'upcoming' || mst === 'NS' || mst === 'TBD') return true;
    return !!(m.kickoffTs && m.kickoffTs > Date.now());
  }

  function renderSchedSportFilters() {
    const el = document.getElementById('schedSportFilterPills');
    const allMatches = (cachedDbMatches && cachedDbMatches.length) ? cachedDbMatches : Store.get('admin_matches', []);
    const allSched = allMatches.filter(isMatchUpcoming);

    // Update source pill counters
    const pillAll = document.getElementById('pillSrcAll');
    const pillMan = document.getElementById('pillSrcManual');
    const pillApi = document.getElementById('pillSrcApi');
    const manCount = allSched.filter(m => m.type === 'manual').length;
    const apiCount = allSched.filter(m => m.type === 'api').length;
    if (pillAll) pillAll.innerHTML = `All Matches <span class="badge ${schedSourceFilter === 'all' ? 'badge-primary' : 'badge-gray'}" style="margin-left:4px;padding:1px 5px;font-size:8.5px;">${allSched.length}</span>`;
    if (pillMan) pillMan.innerHTML = `<i class="fa-solid fa-bolt" style="color:#fbbf24;"></i> Manual Teams (${manCount})`;
    if (pillApi) pillApi.innerHTML = `<i class="fa-solid fa-cloud"></i> API Matches (${apiCount})`;

    if (!el) return;
    el.innerHTML = ADMIN_SPORTS.map(s => {
      const count = s.slug === 'all' ? allSched.length : allSched.filter(m => m.sport === s.slug).length;
      return `<button type="button" class="filter-pill ${schedSportFilter === s.slug ? 'active' : ''}" onclick="AdminApp.setSchedSportFilter('${s.slug}')">
        <i class="fa-solid fa-${s.icon}"></i> ${s.name} <span class="badge ${schedSportFilter === s.slug ? 'badge-primary' : 'badge-gray'}" style="margin-left:4px;padding:1px 5px;font-size:8.5px;">${count}</span>
      </button>`;
    }).join('');
  }

  const SCHED_PAGE_SIZE = 50;
  let schedVisibleCount = 100;

  function loadMoreSchedule() {
    schedVisibleCount += SCHED_PAGE_SIZE;
    renderScheduleView();
  }

  function showAllSchedule() {
    schedVisibleCount = 999999;
    renderScheduleView();
  }

  function setSchedSportFilter(slug) {
    schedSportFilter = slug;
    schedVisibleCount = 100;
    renderSchedSportFilters();
    renderScheduleView();
  }

  function filterScheduleTable(val) {
    schedSearchQuery = (val || '').trim().toLowerCase();
    schedVisibleCount = 100;
    renderScheduleView();
  }

  let schedSourceFilter = 'all';
  let selectedSchedMatchIds = new Set();

  function updateSelectedScheduleToolbar() {
    const count = selectedSchedMatchIds.size;
    const btnDel = document.getElementById('btnDeleteSelectedSched');
    const countSpan = document.getElementById('schedSelectedCount');
    if (countSpan) countSpan.textContent = String(count);
    if (btnDel) {
      btnDel.style.display = count > 0 ? 'inline-flex' : 'none';
    }
    const rowCbs = Array.from(document.querySelectorAll('#scheduleTableBody .sched-row-cb'));
    const allChecked = rowCbs.length > 0 && rowCbs.every(cb => cb.checked);
    const cb1 = document.getElementById('selectAllSchedCb');
    const cb2 = document.getElementById('selectAllSchedToolbarCb');
    if (cb1) cb1.checked = allChecked;
    if (cb2) cb2.checked = allChecked;
  }

  function onScheduleCheckChange(id, checked) {
    const key = String(id);
    if (checked) {
      selectedSchedMatchIds.add(key);
    } else {
      selectedSchedMatchIds.delete(key);
    }
    updateSelectedScheduleToolbar();
  }

  function toggleSelectAllSchedule(checked) {
    const rowCbs = document.querySelectorAll('#scheduleTableBody .sched-row-cb');
    rowCbs.forEach(cb => {
      cb.checked = !!checked;
      const key = String(cb.value);
      if (checked) {
        selectedSchedMatchIds.add(key);
      } else {
        selectedSchedMatchIds.delete(key);
      }
    });
    updateSelectedScheduleToolbar();
  }

  function filterScheduleSource(src, btn) {
    schedSourceFilter = src;
    schedVisibleCount = 100;
    document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
    if (btn) btn.classList.add('active');
    renderScheduleView();
  }

  function renderSmallTeamEmblem(name, logoUrl) {
    const clean = String(name || '').trim();
    const rawUrl = logoUrl || teamsLogoMap.get(clean.toLowerCase());
    if (rawUrl) {
      const src = (rawUrl.startsWith('http://') || rawUrl.startsWith('https://')) ? rawUrl : `../${rawUrl}`;
      return `<img src="${esc(src)}" alt="${esc(clean)}" class="team-emblem-img-sm" style="width:20px;height:20px;max-width:20px;max-height:20px;object-fit:contain;border-radius:3px;display:inline-block;vertical-align:middle;margin-right:5px;flex-shrink:0;">`;
    }
    return `<span style="display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:3px;background:rgba(255,255,255,0.08);font-size:8.5px;font-weight:700;color:var(--primary);margin-right:5px;flex-shrink:0;">${esc(clean.substring(0,2).toUpperCase())}</span>`;
  }

  function renderScheduleView() {
    migrateMatches();
    renderSchedSportFilters();

    const allMatches = (cachedDbMatches && cachedDbMatches.length) ? cachedDbMatches : Store.get('admin_matches', []);
    let matches = allMatches.filter(isMatchUpcoming).sort((x, y) => (x.kickoffTs || 0) - (y.kickoffTs || 0));

    // If cache has no scheduled matches and we have not yet fetched fresh from the database, auto-pull live database matches
    if (!matches.length && !isFetchingScheduleDb && !hasFetchedScheduleFromServer) {
      const tbody = document.getElementById('scheduleTableBody');
      if (tbody) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:34px;color:var(--text-dim);"><i class="fa-solid fa-spinner fa-spin" style="font-size:22px;margin-bottom:8px;display:block;color:var(--primary)"></i>Connecting to MySQL database and loading scheduled games...</td></tr>`;
      }
      refreshScheduleFromDb();
      return;
    }

    if (schedSourceFilter === 'manual') {
      matches = matches.filter(m => m.type === 'manual');
    } else if (schedSourceFilter === 'api') {
      matches = matches.filter(m => m.type === 'api');
    }

    if (schedSportFilter !== 'all') {
      matches = matches.filter(m => m.sport === schedSportFilter);
    }
    if (schedSearchQuery) {
      matches = matches.filter(m => {
        const full = `${m.home} ${m.away} ${m.league} ${m.sport}`.toLowerCase();
        return full.includes(schedSearchQuery);
      });
    }

    if (lastCreatedMatchId) {
      const createdIdx = matches.findIndex(m => String(m.id) === String(lastCreatedMatchId));
      if (createdIdx > -1) {
        const [cm] = matches.splice(createdIdx, 1);
        cm._justCreated = true;
        matches.unshift(cm);
      }
    }

    const tbody = document.getElementById('scheduleTableBody');
    if (!tbody) return;

    if (!matches.length) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:34px;color:var(--text-dim);"><i class="fa-solid fa-calendar-xmark" style="font-size:22px;margin-bottom:8px;display:block;color:var(--text-muted)"></i>No scheduled ${schedSportFilter !== 'all' ? getSportMeta(schedSportFilter).name : ''} matches found matching your filters.</td></tr>`;
      updateSelectedScheduleToolbar();
      return;
    }

    const totalMatching = matches.length;
    const visibleMatches = matches.slice(0, schedVisibleCount);

    const rowsHtml = visibleMatches.map(m => {
      const isManual = m.type === 'manual';
      const o = m.odds || {};
      const out = presetOutcome(m);
      const notStarted = (m.status || '').toLowerCase() === 'scheduled' && !(m.clock > 0);
      const kd = new Date(m.kickoffTs || (m.kickoff ? String(m.kickoff).trim().replace(' ', 'T') + (String(m.kickoff).includes('Z') ? '' : 'Z') : Date.now()));
      const kDate = kd.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
      const kTime = kd.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false }) + ' GMT';
      const id = esc(m.id);
      const isChecked = selectedSchedMatchIds.has(String(m.id));
      const sportMeta = getSportMeta(m.sport);
      const isNewCustom = m._justCreated || String(m.id) === String(lastCreatedMatchId);

      const isApi = !isManual;
      const goalsList = (m.director && m.director.goalsStaged) || [];
      const goalsDesc = goalsList.map(g => `${g.minute}' ${g.team === 'home' ? 'H' : 'A'}`).join(', ');

      const outcomeCell = isApi
        ? `<div>
             <span class="badge badge-success" style="font-weight:700;"><i class="fa-solid fa-cloud"></i> API Managed</span>
             <div style="font-size:9.5px;color:var(--text-dim);margin-top:3px;">Real Match Scores via Feed</div>
           </div>`
        : (out.set
            ? `<div>
                 <b class="num" style="color:#5bf08c;font-size:13px;">${out.home} - ${out.away}</b> 
                 <span class="badge badge-${out.tone}" style="font-weight:700;"><i class="fa-solid fa-flag-checkered"></i> ${out.label}</span>
               </div>
               <div style="font-size:9.5px;color:#94a3b8;margin-top:3px;line-height:1.3;">
                 ${goalsList.length ? `<span style="color:#e2e8f0;font-weight:600;">⚽ Goals:</span> ${esc(goalsDesc)}` : '<span style="color:var(--text-dim);">No goals preset (0-0)</span>'}
               </div>
               <div style="margin-top:4px;">
                 <button class="btn btn-secondary btn-sm" style="padding:2px 7px;font-size:9px;" onclick="AdminApp.openDirectorForMatch('${id}')" title="Adjust preset outcome & goal minutes">
                   <i class="fa-solid fa-pen-nib"></i> Edit Preset Plan
                 </button>
               </div>`
            : `<span class="badge badge-gray">Not set</span><div style="font-size:9px;color:var(--text-dim);margin-top:2px;">Use Director Mode</div>`);

      const actionsCell = isApi
        ? `<div class="table-actions sched-actions">
             <button class="btn btn-sm ${o.locked ? 'btn-danger' : 'btn-secondary'}" onclick="AdminApp.toggleOddsLockDb('${id}')" title="${o.locked ? 'Unlock Odds' : 'Lock Odds'}">
               <i class="fa-solid ${o.locked ? 'fa-lock' : 'fa-lock-open'}"></i> ${o.locked ? 'Unlock' : 'Lock'}
             </button>
             <button class="btn btn-sm ${m.is_cashout_locked ? 'btn-danger' : 'btn-secondary'}" onclick="AdminApp.toggleCashoutLockDb('${id}')" title="${m.is_cashout_locked ? 'Unlock Cashout' : 'Lock Cashout'}">
               <i class="fa-solid ${m.is_cashout_locked ? 'fa-ban' : 'fa-hand-holding-dollar'}"></i> ${m.is_cashout_locked ? 'Unlock CO' : 'Lock CO'}
             </button>
             <button class="btn btn-secondary btn-sm" onclick="AdminApp.openEditKickoffModal('${id}')" title="Edit kick-off date & time">
               <i class="fa-solid fa-clock"></i>
             </button>
             <button class="btn btn-secondary btn-sm" onclick="AdminApp.openEditOddsModal('${id}')" title="Edit 1X2 odds">
               <i class="fa-solid fa-calculator"></i>
             </button>
             <button class="action-btn decline" onclick="AdminApp.deleteMatch('${id}')" title="Delete scheduled match from database">
               <i class="fa-solid fa-trash-can"></i>
             </button>
           </div>`
        : `<div class="table-actions sched-actions">
             <button class="btn btn-primary btn-sm" onclick="AdminApp.startMatch('${id}')" title="Kick off now and move this match to Live Matches">
               <i class="fa-solid fa-play"></i> Start
             </button>
             <button class="btn btn-secondary btn-sm" onclick="AdminApp.openDirectorForMatch('${id}')" title="Set match goals outcome and minute of each goal">
               <i class="fa-solid fa-clapperboard"></i> Director
             </button>
             <button class="btn btn-secondary btn-sm" onclick="AdminApp.openEditKickoffModal('${id}')" title="Edit kick-off date & time">
               <i class="fa-solid fa-clock"></i> Kick-off
             </button>
             <button class="btn btn-secondary btn-sm" onclick="AdminApp.openEditOddsModal('${id}')" title="Edit 1X2 odds">
               <i class="fa-solid fa-calculator"></i> Odds
             </button>
             <button class="action-btn decline" onclick="AdminApp.deleteMatch('${id}')" title="Delete scheduled match from database">
               <i class="fa-solid fa-trash-can"></i>
             </button>
           </div>`;

      return `
      <tr class="src-row ${isManual ? 'src-manual' : 'src-api'}" style="${isNewCustom ? 'background:rgba(16,185,129,0.12);outline:1px solid rgba(16,185,129,0.4);' : ''}">
        <td style="text-align:center;">
          <input type="checkbox" class="sched-row-cb" value="${id}" ${isChecked ? 'checked' : ''} onchange="AdminApp.onScheduleCheckChange('${id}', this.checked)" style="width:16px;height:16px;accent-color:var(--primary);cursor:pointer;">
        </td>
        <td>
          ${isNewCustom ? '<div style="margin-bottom:3px;"><span class="badge badge-success" style="font-size:8.5px;padding:1px 6px;background:rgba(16,185,129,0.25);border:1px solid #10b981;color:#10b981;font-weight:800;"><i class="fa-solid fa-sparkles"></i> NEW CUSTOM</span></div>' : ''}
          <span class="src-tag ${isManual ? 'manual' : 'api'}"><i class="fa-solid ${isManual ? 'fa-wand-magic-sparkles' : 'fa-cloud'}" style="margin-right:4px;"></i>${isManual ? 'Manual Game' : 'API Game'}</span>
          <div style="font-size:9.5px;color:var(--text-dim);margin-top:3px;font-family:monospace;">#${id}</div>
        </td>
        <td>
          <span class="badge badge-purple" style="white-space:nowrap;"><i class="fa-solid fa-${sportMeta.icon}"></i> ${sportMeta.name}</span>
        </td>
        <td>
          <div style="font-weight:700;color:#fff;display:flex;align-items:center;flex-wrap:wrap;gap:4px;">
            <span style="display:inline-flex;align-items:center;">${esc(m.home)}</span>
            <span style="color:var(--text-dim);font-weight:400;font-size:11px;margin:0 2px;">vs</span>
            <span style="display:inline-flex;align-items:center;">${esc(m.away)}</span>
          </div>
          <div style="font-size:10px;color:var(--text-dim);margin-top:2px;">
            ${isManual && (m.sport === 'football' || !m.sport) ? '<span class="badge badge-purple" style="font-size:9px;padding:1px 5px;margin-right:4px;">Friendly</span>' : ''}
            ${esc(isManual && (m.sport === 'football' || !m.sport) ? 'Friendly' : (m.league || 'League'))}
          </div>
        </td>
        <td>
          <div style="font-weight:700;color:var(--accent);white-space:nowrap;"><i class="fa-regular fa-clock"></i> ${kTime} GMT (Accra)</div>
          <div style="font-size:10.5px;color:#fff;">${kDate}</div>
          <div style="font-size:9px;color:var(--text-dim);">${esc(relativeKick(m.kickoffTs, m.status))} &middot; ${m.duration_minutes || 90} mins</div>
        </td>
        <td>
          <div class="odds-1x2">
            <span><i>1</i><b class="num">${Number(o.home || 0).toFixed(2)}</b></span>
            <span><i>X</i><b class="num">${Number(o.draw || 0).toFixed(2)}</b></span>
            <span><i>2</i><b class="num">${Number(o.away || 0).toFixed(2)}</b></span>
          </div>
          ${o.locked ? '<div style="font-size:9px;color:var(--danger);margin-top:3px;"><i class="fa-solid fa-lock"></i> Locked</div>' : ''}
        </td>
        <td>${outcomeCell}</td>
        <td>${actionsCell}</td>
      </tr>`;
    }).join('');

    let loadMoreRow = '';
    if (totalMatching > visibleMatches.length) {
      const remaining = totalMatching - visibleMatches.length;
      loadMoreRow = `
        <tr>
          <td colspan="8" style="text-align:center;padding:18px;background:rgba(255,255,255,0.02);border-top:1px solid var(--border);">
            <div style="display:flex;align-items:center;justify-content:center;gap:12px;flex-wrap:wrap;">
              <span style="font-size:12px;color:var(--text-dim);">Showing <b>${visibleMatches.length}</b> of <b>${totalMatching}</b> scheduled matches</span>
              <button class="btn btn-secondary btn-sm" onclick="AdminApp.loadMoreSchedule()"><i class="fa-solid fa-angles-down"></i> Load More Matches (+${Math.min(SCHED_PAGE_SIZE, remaining)})</button>
              <button class="btn btn-outline btn-sm" onclick="AdminApp.showAllSchedule()">Show All (${totalMatching})</button>
            </div>
          </td>
        </tr>
      `;
    }

    tbody.innerHTML = rowsHtml + loadMoreRow;
    updateSelectedScheduleToolbar();
  }

  // 13. Director Goal Timings View (Stage goal times and auto-simulation)
  function renderDirectorView() {
    const matches = Store.get('admin_matches', []).filter(m => m.type === 'manual');
    const container = document.getElementById('directorMatchesContainer');
    if (!container) return;

    if (!matches.length) {
      container.innerHTML = `<div style="text-align:center;padding:40px;color:var(--text-dim);">No manually created matches available. Create a match in "Match Schedule & Clock" using custom teams first!</div>`;
      return;
    }

    container.innerHTML = matches.map(m => {
      const goals = (m.director && m.director.goalsStaged) || [];
      return `
        <div class="card-panel" style="margin-bottom:20px;">
          <div class="panel-header">
            <div>
              <span class="badge badge-purple">[MANUALLY CREATED MATCH]</span>
              <h3 style="font-size:14px;margin-top:6px;">${esc(m.home)} vs ${esc(m.away)}</h3>
              <div style="font-size:9.5px;color:var(--text-dim);margin-top:2px;">
                Current Score: <b style="color:var(--primary-hover)">${m.homeScore || 0} - ${m.awayScore || 0}</b> &middot; Clock: <b>${m.clock || 0}'</b> (${m.clockRunning ? 'Running' : 'Paused'})
              </div>
            </div>
            <div style="display:flex;gap:8px;">
              <button class="btn btn-primary btn-sm" onclick="AdminApp.openAddGoalStageModal('${esc(m.id)}')">
                <i class="fa-solid fa-plus"></i> Stage Goal Timing
              </button>
            </div>
          </div>

          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-top:14px;">
            <div style="background:var(--bg-body);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px;">
              <span style="font-size:9px;color:var(--text-dim);text-transform:uppercase;font-weight:700;">Total Target Goals</span>
              <div class="num" style="font-size:15.5px;color:#fff">${m.director ? m.director.totalGoals : 0} Goals</div>
            </div>
            <div style="background:var(--bg-body);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px;">
              <span style="font-size:9px;color:var(--text-dim);text-transform:uppercase;font-weight:700;">Match Duration</span>
              <div class="num" style="font-size:15.5px;color:#fff">${m.director ? m.director.matchDuration : 90} Minutes</div>
            </div>
          </div>

          <h4 style="font-size:10.5px;font-weight:700;color:var(--text-muted);margin:18px 0 10px;text-transform:uppercase;letter-spacing:0.04em;">Staged Goal Timeline & Triggers</h4>
          <div style="display:flex;flex-direction:column;gap:8px;">
            ${goals.length ? goals.map((g, gIdx) => `
              <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:var(--bg-body);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <div style="display:flex;align-items:center;gap:12px;">
                  <span class="badge badge-${g.triggered ? 'success' : 'warning'} num">${g.minute}'</span>
                  <span style="font-weight:600;color:#fff;">Goal for: <b style="color:var(--primary-hover)">${g.team === 'home' ? esc(m.home) : esc(m.away)}</b></span>
                  ${g.triggered ? '<span class="badge badge-success"><i class="fa-solid fa-check"></i> Triggered & Scored</span>' : '<span class="badge badge-gray"><i class="fa-solid fa-clock"></i> Waiting for Clock</span>'}
                </div>
                <button class="action-btn decline" onclick="AdminApp.removeStagedGoal('${esc(m.id)}', ${gIdx})" title="Delete Goal Stage">
                  <i class="fa-solid fa-trash-can"></i>
                </button>
              </div>
            `).join('') : '<div style="font-size:9.5px;color:var(--text-dim);padding:8px 0;">No goals staged yet. Click "+ Stage Goal Timing" to set exact goal minutes.</div>'}
          </div>
        </div>
      `;
    }).join('');
  }

  // 14. Edit Odds & Markets View (Smart Algorithmic Auto-calculation of all markets from 1X2)
  let selectedOddsMatchId = null;
  function renderOddsView() {
    const matches = Store.get('admin_matches', []);
    const select = document.getElementById('oddsMatchSelect');
    if (!select) return;

    if (!selectedOddsMatchId && matches.length) {
      selectedOddsMatchId = matches[0].id;
    }

    select.innerHTML = matches.map(m => `
      <option value="${esc(m.id)}" ${m.id === selectedOddsMatchId ? 'selected' : ''}>
        ${esc(m.home)} vs ${esc(m.away)} (${m.type.toUpperCase()} - ${m.status})
      </option>
    `).join('');

    const targetMatch = matches.find(m => m.id === selectedOddsMatchId) || matches[0];
    if (!targetMatch) return;

    const o = targetMatch.odds || { home: 1.85, draw: 3.40, away: 4.20, locked: false };

    // Fill 1X2 inputs
    const inH = document.getElementById('oddsInput1');
    const inD = document.getElementById('oddsInputX');
    const inA = document.getElementById('oddsInput2');
    const lockBtn = document.getElementById('oddsLockButton');

    if (inH) inH.value = o.home;
    if (inD) inD.value = o.draw;
    if (inA) inA.value = o.away;

    if (lockBtn) {
      lockBtn.innerHTML = o.locked ? '<i class="fa-solid fa-lock"></i> Odds Locked' : '<i class="fa-solid fa-lock-open"></i> Lock Odds';
      lockBtn.className = `btn btn-sm ${o.locked ? 'btn-danger' : 'btn-secondary'}`;
    }

    // Auto-calculate secondary markets
    const calc = calculateMarketsFrom1X2(o.home, o.draw, o.away);

    const elO25 = document.getElementById('calcOver25');
    const elU25 = document.getElementById('calcUnder25');
    const elBttsY = document.getElementById('calcBttsYes');
    const elBttsN = document.getElementById('calcBttsNo');
    const elAh = document.getElementById('calcHandicap');

    if (elO25) elO25.textContent = o.over25 || calc.over25;
    if (elU25) elU25.textContent = o.under25 || calc.under25;
    if (elBttsY) elBttsY.textContent = o.bttsYes || calc.bttsYes;
    if (elBttsN) elBttsN.textContent = o.bttsNo || calc.bttsNo;
    if (elAh) elAh.textContent = o.handicap || calc.handicap;
  }

  // 15. Live Matches Running View (Table form with Sports Filter, Start Time, End FT, Delete)
  function renderLiveSportFilters() {
    const el = document.getElementById('liveSportFilterPills');
    if (!el) return;
    const allLive = Store.get('admin_matches', []).filter(m => m.status === 'live');
    el.innerHTML = ADMIN_SPORTS.map(s => {
      const count = s.slug === 'all' ? allLive.length : allLive.filter(m => m.sport === s.slug).length;
      return `<button type="button" class="filter-pill ${liveSportFilter === s.slug ? 'active' : ''}" onclick="AdminApp.setLiveSportFilter('${s.slug}')">
        <i class="fa-solid fa-${s.icon}"></i> ${s.name} <span class="badge ${liveSportFilter === s.slug ? 'badge-primary' : 'badge-gray'}" style="margin-left:4px;padding:1px 5px;font-size:8.5px;">${count}</span>
      </button>`;
    }).join('');
  }

  function setLiveSportFilter(slug) {
    liveSportFilter = slug;
    renderLiveSportFilters();
    renderLiveMatchesView();
  }

  function filterLiveTable(val) {
    liveSearchQuery = (val || '').trim().toLowerCase();
    renderLiveMatchesView();
  }

  function toggleLiveViewMode() {
    liveViewMode = liveViewMode === 'table' ? 'cards' : 'table';
    const btn = document.getElementById('liveViewToggleBtn');
    if (btn) {
      btn.innerHTML = liveViewMode === 'table'
        ? '<i class="fa-solid fa-table-cells-large"></i> Switch to Cards'
        : '<i class="fa-solid fa-table"></i> Switch to Table';
    }
    const tWrap = document.getElementById('liveTableWrap');
    const cWrap = document.getElementById('liveMatchesBoardContainer');
    if (tWrap && cWrap) {
      tWrap.style.display = liveViewMode === 'table' ? '' : 'none';
      cWrap.style.display = liveViewMode === 'cards' ? '' : 'none';
    }
    renderLiveMatchesView();
  }

  function renderLiveMatchesView() {
    renderLiveSportFilters();

    let matches = Store.get('admin_matches', []).filter(m => m.status === 'live');
    if (liveSportFilter !== 'all') {
      matches = matches.filter(m => m.sport === liveSportFilter);
    }
    if (liveSearchQuery) {
      matches = matches.filter(m => {
        const full = `${m.home} ${m.away} ${m.league} ${m.sport}`.toLowerCase();
        return full.includes(liveSearchQuery);
      });
    }

    const tWrap = document.getElementById('liveTableWrap');
    const tbody = document.getElementById('liveTableBody');
    const cardContainer = document.getElementById('liveMatchesBoardContainer');

    if (tWrap && cardContainer) {
      tWrap.style.display = liveViewMode === 'table' ? '' : 'none';
      cardContainer.style.display = liveViewMode === 'cards' ? '' : 'none';
    }

    // 1. TABLE FORM RENDERING
    if (tbody) {
      if (!matches.length) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:36px;color:var(--text-dim);"><i class="fa-solid fa-tower-broadcast" style="font-size:24px;margin-bottom:10px;color:var(--primary);display:block"></i>No ${liveSportFilter !== 'all' ? getSportMeta(liveSportFilter).name : ''} matches are currently running live. Press Start on a scheduled match in Match Schedule to kick it off.</td></tr>`;
      } else {
        tbody.innerHTML = matches.map(m => {
          const isManual = m.type === 'manual';
          const o = m.odds || {};
          const kd = new Date(m.kickoffTs || (m.kickoff ? String(m.kickoff).trim().replace(' ', 'T') + (String(m.kickoff).includes('Z') ? '' : 'Z') : Date.now()));
          const kDate = kd.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
          const kTime = kd.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false });
          const id = esc(m.id);
          const sportMeta = getSportMeta(m.sport);

          return `
          <tr class="src-row ${isManual ? 'src-manual' : 'src-api'}">
            <td>
              <span class="src-tag ${isManual ? 'manual' : 'api'}"><i class="fa-solid ${isManual ? 'fa-wand-magic-sparkles' : 'fa-cloud'}" style="margin-right:4px;"></i>${isManual ? 'Manual Game' : 'API Game'}</span>
              <div style="font-size:9.5px;color:var(--text-dim);margin-top:3px;font-family:monospace;">#${id}</div>
            </td>
            <td>
              <span class="badge badge-purple" style="white-space:nowrap;"><i class="fa-solid fa-${sportMeta.icon}"></i> ${sportMeta.name}</span>
            </td>
            <td>
              <div style="font-weight:700;color:#fff">${esc(m.home)} vs ${esc(m.away)}</div>
              <div style="font-size:10px;color:var(--text-dim)">
                ${isManual && (m.sport === 'football' || !m.sport) ? '<span class="badge badge-purple" style="font-size:9px;padding:1px 5px;margin-right:4px;">Friendly</span>' : ''}
                ${esc(isManual && (m.sport === 'football' || !m.sport) ? 'Friendly' : (m.league || 'League'))}
              </div>
            </td>
            <td>
              <div style="font-weight:700;color:var(--accent);white-space:nowrap;"><i class="fa-regular fa-clock"></i> ${kTime} GMT (Accra)</div>
              <div style="font-size:10.5px;color:#fff;">${kDate}</div>
              <div style="font-size:9px;color:var(--text-dim);">${m.duration_minutes || 90} mins total</div>
            </td>
            <td>
              <div class="num" style="font-size:20px;font-weight:800;color:var(--primary-hover);letter-spacing:0.04em;">
                ${m.homeScore || 0} - ${m.awayScore || 0}
              </div>
              ${isManual ? `
              <div style="display:flex;gap:4px;margin-top:4px;">
                <button class="btn btn-secondary btn-xs" onclick="AdminApp.quickAddGoal('${id}', 'home')" title="Add +1 goal for ${esc(m.home)}">+1 Home</button>
                <button class="btn btn-secondary btn-xs" onclick="AdminApp.quickAddGoal('${id}', 'away')" title="Add +1 goal for ${esc(m.away)}">+1 Away</button>
              </div>` : `<div style="font-size:9.5px;color:var(--text-dim);margin-top:4px;"><i class="fa-solid fa-rotate"></i> API Feed Synced</div>`}
            </td>
            <td>
              ${!isManual ? `
                <div>
                  <span class="badge badge-success" style="font-weight:700;"><i class="fa-solid fa-cloud"></i> API Managed</span>
                  <div style="font-size:9.5px;color:var(--text-dim);margin-top:3px;">Real Match Scores via Feed</div>
                </div>
              ` : ((m.director && Array.isArray(m.director.goalsStaged) && m.director.goalsStaged.length)
                ? `<div style="max-width:190px;">
                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                      <span class="badge" style="background:rgba(10,182,70,0.18);color:#0ab646;border:1px solid #0ab646;font-weight:700;font-size:10px;">
                        <i class="fa-solid fa-bullseye"></i> ${m.director.outcome ? (m.director.outcome === 'home' ? 'Home Win' : (m.director.outcome === 'away' ? 'Away Win' : 'Draw')) : 'Target'} ${m.director.targetHome != null ? m.director.targetHome : ''} - ${m.director.targetAway != null ? m.director.targetAway : ''}
                      </span>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:3px;margin-bottom:4px;">
                      ${m.director.goalsStaged.map(g => {
                        const isTrig = g.triggered || (parseInt(g.minute, 10) <= (m.clock || 0));
                        const teamTag = g.team === 'home' ? esc(m.home.substring(0,3)).toUpperCase() : esc(m.away.substring(0,3)).toUpperCase();
                        return isTrig
                          ? `<span class="badge" style="background:rgba(10,182,70,0.22);color:#0ab646;border:1px solid #0ab646;font-size:9.5px;padding:2px 5px;" title="Goal triggered at ${g.minute}'"><i class="fa-solid fa-check"></i> ${g.minute}' ${teamTag}</span>`
                          : `<span class="badge" style="background:rgba(255,255,255,0.06);color:var(--text-muted);border:1px dashed var(--border);font-size:9.5px;padding:2px 5px;" title="Pending staged goal at ${g.minute}'"><i class="fa-regular fa-clock"></i> ${g.minute}' ${teamTag}</span>`;
                      }).join('')}
                    </div>
                    <button class="btn btn-secondary btn-xs" onclick="AdminApp.openDirectorForMatch('${id}')" style="font-size:9.5px;padding:1px 6px;"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                  </div>`
                : `<div>
                    <span style="font-size:10px;color:var(--text-dim);display:block;margin-bottom:3px;">No preset set (0-0)</span>
                    <button class="btn btn-primary btn-xs" onclick="AdminApp.openDirectorForMatch('${id}')" style="font-size:10px;padding:2px 7px;"><i class="fa-solid fa-clapperboard"></i> Set Preset Goals</button>
                  </div>`
              )}
            </td>
            <td>
              ${isManual ? `
              <div class="clock-widget" style="display:inline-flex;align-items:center;gap:6px;">
                <span class="clock-timer" style="font-size:16px;font-weight:700;">${m.clock}'</span>
                <div class="clock-controls">
                  <button class="action-btn ${m.clockRunning ? 'decline' : 'approve'}" onclick="AdminApp.toggleMatchClock('${id}')" title="${m.clockRunning ? 'Pause Clock' : 'Resume Clock'}">
                    <i class="fa-solid fa-${m.clockRunning ? 'pause' : 'play'}"></i>
                  </button>
                  <button class="action-btn" onclick="AdminApp.stepMatchClock('${id}', 1)" title="Advance 1 Minute">+1m</button>
                  <button class="action-btn" onclick="AdminApp.resetMatchClock('${id}')" title="Reset clock to 0 and send back to Schedule">
                    <i class="fa-solid fa-rotate-left"></i>
                  </button>
                </div>
              </div>` : `
              <div style="display:inline-flex;align-items:center;gap:6px;">
                <span class="clock-timer" style="font-size:16px;font-weight:700;color:#fff;">${m.api_elapsed ? m.api_elapsed + "'" : (m.clock ? m.clock + "'" : "LIVE")}</span>
                <span class="badge badge-purple" style="font-size:9.5px;font-weight:700;">${m.match_status || '1H'}</span>
              </div>
              `}
              <div style="margin-top:4px;"><span class="badge badge-success"><i class="fa-solid fa-${isManual ? 'circle-play' : 'tower-broadcast'}"></i> ${isManual ? 'LIVE' : 'API LIVE'}</span></div>
            </td>
            <td>
              <div class="odds-1x2">
                <span><i>1</i><b class="num">${Number(o.home || 0).toFixed(2)}</b></span>
                <span><i>X</i><b class="num">${Number(o.draw || 0).toFixed(2)}</b></span>
                <span><i>2</i><b class="num">${Number(o.away || 0).toFixed(2)}</b></span>
              </div>
              <div style="margin-top:4px;">
                ${(m.odds && m.odds.locked) || m.clock >= 88 || (m.clock >= 85 && Math.abs((m.homeScore||0)-(m.awayScore||0)) >= 2)
                  ? `<span class="badge badge-warning" style="background:rgba(239,106,18,0.2);color:#ef6a12;border:1px solid #ef6a12;font-size:9.5px;"><i class="fa-solid fa-lock"></i> LOCKED</span>`
                  : `<span class="badge badge-success" style="font-size:9.5px;"><i class="fa-solid fa-arrow-trend-down"></i> IN-PLAY</span>`}
              </div>
            </td>
            <td>
              <div class="table-actions" style="display:flex;gap:6px;align-items:center;flex-wrap:nowrap;">
                ${isManual ? `
                <button class="btn btn-secondary btn-sm" onclick="AdminApp.openDirectorForMatch('${id}')" title="Set match goals outcome and minute of each goal">
                  <i class="fa-solid fa-clapperboard"></i> Director
                </button>` : `
                <button class="btn btn-sm ${o.locked ? 'btn-danger' : 'btn-secondary'}" onclick="AdminApp.toggleOddsLockDb('${id}')" title="${o.locked ? 'Unlock Odds' : 'Lock Odds'}">
                  <i class="fa-solid ${o.locked ? 'fa-lock' : 'fa-lock-open'}"></i> ${o.locked ? 'Unlock' : 'Lock'}
                </button>
                <button class="btn btn-sm ${m.is_cashout_locked ? 'btn-danger' : 'btn-secondary'}" onclick="AdminApp.toggleCashoutLockDb('${id}')" title="${m.is_cashout_locked ? 'Unlock Cashout' : 'Lock Cashout'}">
                  <i class="fa-solid ${m.is_cashout_locked ? 'fa-ban' : 'fa-hand-holding-dollar'}"></i> ${m.is_cashout_locked ? 'Unlock CO' : 'Lock CO'}
                </button>
                <button class="btn btn-secondary btn-sm" onclick="AdminApp.openEditOddsModal('${id}')" title="Edit 1X2 odds">
                  <i class="fa-solid fa-calculator"></i> Odds
                </button>`}
                <button class="btn btn-warning btn-sm" onclick="AdminApp.quickEndMatch('${id}')" title="End match now as Full Time (FT)">
                  <i class="fa-solid fa-flag-checkered"></i> End (FT)
                </button>
                <button class="action-btn decline" onclick="AdminApp.deleteMatch('${id}')" title="Delete live match from database">
                  <i class="fa-solid fa-trash-can"></i>
                </button>
              </div>
            </td>
          </tr>`;
        }).join('');
      }
    }

    // 2. CARD VIEW RENDERING (WHEN TOGGLED)
    if (cardContainer && liveViewMode === 'cards') {
      if (!matches.length) {
        cardContainer.innerHTML = `<div style="text-align:center;padding:50px;color:var(--text-dim);"><i class="fa-solid fa-tower-broadcast" style="font-size:24.5px;margin-bottom:12px;color:var(--primary);display:block"></i>No matches are currently running live.</div>`;
      } else {
        cardContainer.innerHTML = matches.map(m => {
          const kd = new Date(m.kickoffTs || (m.kickoff ? String(m.kickoff).trim().replace(' ', 'T') + (String(m.kickoff).includes('Z') ? '' : 'Z') : Date.now()));
          const kTime = kd.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false });
          const kDate = kd.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', weekday: 'short', day: '2-digit', month: 'short' });
          const id = esc(m.id);
          return `
          <div class="card-panel" style="margin-bottom:20px;border-left:4px solid var(--primary);">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="badge badge-success"><i class="fa-solid fa-circle-play"></i> LIVE IN-PLAY</span>
                <span class="badge badge-purple">${esc(m.type === 'manual' && (m.sport === 'football' || !m.sport) ? 'Friendly' : (m.league || 'Friendly'))}</span>
                <span class="src-tag ${m.type === 'manual' ? 'manual' : 'api'}"><i class="fa-solid ${m.type === 'manual' ? 'fa-wand-magic-sparkles' : 'fa-cloud'}" style="margin-right:3px;"></i>${m.type === 'manual' ? 'Manual Game' : 'API Game'}</span>
                <span style="font-size:10px;color:var(--accent);"><i class="fa-regular fa-clock"></i> Start: ${kTime} GMT (${kDate})</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;">
                <div class="clock-widget">
                  <span class="clock-timer" style="font-size:18.5px;">${m.clock}'</span>
                  <div class="clock-controls">
                    <button class="action-btn ${m.clockRunning ? 'decline' : 'approve'}" onclick="AdminApp.toggleMatchClock('${id}')" title="${m.clockRunning ? 'Pause Clock' : 'Resume Clock'}">
                      <i class="fa-solid fa-${m.clockRunning ? 'pause' : 'play'}"></i>
                    </button>
                    <button class="action-btn" onclick="AdminApp.stepMatchClock('${id}', 1)" title="Advance 1 Minute">+1m</button>
                    <button class="action-btn" onclick="AdminApp.resetMatchClock('${id}')" title="Reset clock to 0 and send back to the Schedule">
                      <i class="fa-solid fa-rotate-left"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:20px;padding:16px 0;text-align:center;">
              <div>
                <h3 style="font-size:14px;color:#fff;">${esc(m.home)}</h3>
                <span class="badge badge-gray num" style="margin-top:6px;">Odd: ${m.odds ? m.odds.home : '2.00'}</span>
              </div>
              <div>
                <div class="num" style="font-size:26.5px;font-weight:800;color:var(--primary-hover);letter-spacing:0.06em;">
                  ${m.homeScore || 0} - ${m.awayScore || 0}
                </div>
                <span style="font-size:9px;color:var(--text-dim);text-transform:uppercase;letter-spacing:0.06em;">Current Score</span>
              </div>
              <div>
                <h3 style="font-size:14px;color:#fff;">${esc(m.away)}</h3>
                <span class="badge badge-gray num" style="margin-top:6px;">Odd: ${m.odds ? m.odds.away : '3.50'}</span>
              </div>
            </div>

            <div style="display:flex;justify-content:center;gap:10px;margin-top:16px;flex-wrap:wrap;border-top:1px solid var(--border);padding-top:14px;">
              <button class="btn btn-secondary btn-sm" onclick="AdminApp.quickAddGoal('${id}', 'home')">
                <i class="fa-solid fa-futbol"></i> +1 Goal Home
              </button>
              <button class="btn btn-secondary btn-sm" onclick="AdminApp.quickAddGoal('${id}', 'away')">
                <i class="fa-solid fa-futbol"></i> +1 Goal Away
              </button>
              <button class="btn btn-warning btn-sm" onclick="AdminApp.quickEndMatch('${id}')" title="End match as Full Time">
                <i class="fa-solid fa-flag-checkered"></i> End (FT)
              </button>
              <button class="btn btn-danger btn-sm" onclick="AdminApp.deleteMatch('${id}')" title="Delete live match from database">
                <i class="fa-solid fa-trash-can"></i> Delete Match
              </button>
            </div>
          </div>
        `;
        }).join('');
      }
    }
  }

  // 16. Payment Gateways View (Database persistence & No-Referrer Link Rail)
  let adminGatewaysCache = [];

  async function loadGatewaysFromApi() {
    try {
      const res = await fetch('../api/gateways.php?action=list');
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.gateways)) {
        adminGatewaysCache = data.gateways;
        Store.set('admin_gateways', adminGatewaysCache);
        return adminGatewaysCache;
      }
    } catch (e) {
      console.warn('Could not load gateways from API, using fallback store:', e);
    }
    adminGatewaysCache = Store.get('admin_gateways', []);
    return adminGatewaysCache;
  }

  async function renderGatewaysView() {
    const grid = document.getElementById('gatewaysGrid');
    if (!grid) return;

    grid.innerHTML = `<div style="grid-column:1/-1;padding:30px;text-align:center;color:var(--text-dim);font-size:12px;"><i class="fa-solid fa-spinner fa-spin"></i> Loading payment gateways from database...</div>`;

    const gateways = await loadGatewaysFromApi();

    const activeGw = (gateways || []).find(x => !!x.is_active || !!x.isActive);
    const activeLabelEl = document.getElementById('activeMethodLabel');
    const btnSwVelo = document.getElementById('btnSwitchVelopay');
    const btnSwAkwa = document.getElementById('btnSwitchAkwapay');
    const btnSwPay = document.getElementById('btnSwitchPaypulse');
    const btnSwMomo = document.getElementById('btnSwitchManualMomo');
    if (activeLabelEl) {
      activeLabelEl.textContent = activeGw ? `${activeGw.name} (${activeGw.slug || 'gateway'})` : 'None active';
    }
    if (btnSwPay && btnSwMomo) {
      const isManualActive = activeGw && activeGw.slug === 'manual-momo';
      const isPaypulseActive = activeGw && activeGw.slug === 'paypulse';
      const isAkwapayActive = activeGw && activeGw.slug === 'akwapay';
      const isVelopayActive = activeGw && activeGw.slug === 'velopay';
      btnSwMomo.className = isManualActive ? 'btn btn-primary' : 'btn btn-secondary';
      btnSwPay.className = isPaypulseActive ? 'btn btn-primary' : 'btn btn-secondary';
      if (btnSwAkwa) btnSwAkwa.className = isAkwapayActive ? 'btn btn-primary' : 'btn btn-secondary';
      if (btnSwVelo) btnSwVelo.className = isVelopayActive ? 'btn btn-primary' : 'btn btn-secondary';
    }

    if (!gateways || gateways.length === 0) {
      grid.innerHTML = `<div style="grid-column:1/-1;padding:36px;text-align:center;background:var(--bg-card);border:1px dashed var(--border);border-radius:12px;color:var(--text-dim);">
        <i class="fa-solid fa-credit-card" style="font-size:28px;margin-bottom:10px;display:block;opacity:0.5;"></i>
        <p>No payment gateways configured in the database.</p>
        <button class="btn btn-primary btn-sm" onclick="AdminApp.openGatewayConfigModal('new')" style="margin-top:10px;">
          <i class="fa-solid fa-plus"></i> Add Payment Link / Gateway
        </button>
      </div>`;
      return;
    }

    grid.innerHTML = gateways.map(g => {
      const isActive = !!g.is_active || !!g.isActive;
      const isManualMomo = (g.slug === 'manual-momo');
      const type = g.type || 'payment_link';
      const isPaymentLink = (type === 'payment_link');
      const pUrl = g.payment_url || g.paymentUrl || '';
      const fee = parseFloat(g.fee_pct !== undefined ? g.fee_pct : (g.feePct || 0));
      const minDep = parseFloat(g.min_deposit || 10);
      const maxDep = parseFloat(g.max_deposit || 50000);
      const icon = g.icon_fa || g.icon || (isPaymentLink ? 'mobile-screen-button' : 'credit-card');
      const nets = (g.config && g.config.networks) ? g.config.networks : null;

      return `
      <div class="gateway-card ${isActive ? 'active-service' : ''}">
        <div>
          <div class="gateway-header">
            <div class="gateway-icon">
              <i class="fa-solid fa-${esc(icon)}"></i>
            </div>
            <div>
              <h4 style="font-family:var(--font-display);font-size:12.5px;color:#fff;">${esc(g.name)}</h4>
              <span class="badge badge-${isManualMomo ? 'success' : (isPaymentLink ? 'info' : 'purple')}">
                ${isManualMomo ? '<i class="fa-solid fa-mobile-screen-button"></i> Multi-Step Manual MoMo' : (isPaymentLink ? '<i class="fa-solid fa-link"></i> Direct Payment Link' : '<i class="fa-solid fa-server"></i> Direct Gateway API')}
              </span>
            </div>
          </div>

          <div style="font-size:9.5px;color:var(--text-muted);margin:14px 0;line-height:1.6;">
            ${isManualMomo ? `
              <div><b>Route:</b> <span style="font-family:monospace;color:var(--accent);">${esc(pUrl || 'deposit/')}</span></div>
              <div><b>Limits:</b> GHS ${minDep.toFixed(2)} – GHS ${maxDep.toLocaleString()}</div>
              ${nets && nets.mtn ? `<div><b>MTN MoMo:</b> ${esc(nets.mtn.receiving_number)} (${esc(nets.mtn.ussd_code || '*170#')})</div>` : ''}
              ${nets && nets.telecel ? `<div><b>Telecel Cash:</b> ${esc(nets.telecel.receiving_number)} (${esc(nets.telecel.ussd_code || '*110#')})</div>` : ''}
            ` : (isPaymentLink ? `
              <div><b>Payment Link URL:</b> <span style="font-family:monospace;color:var(--accent);word-break:break-all;">${esc(pUrl || 'Not Configured')}</span></div>
              ${g.instructions ? `<div style="margin-top:4px;"><b>Instructions:</b> <span style="color:#ddd;">${esc(g.instructions)}</span></div>` : ''}
              <div><b>Processing Fee:</b> ${fee}%</div>
            ` : `
              <div><b>Route / URL:</b> <span style="font-family:monospace;color:var(--accent);word-break:break-all;">${esc(pUrl || (g.config && g.config.apiUrl) || 'N/A')}</span></div>
              <div><b>Limits:</b> GHS ${minDep.toFixed(2)} – GHS ${maxDep.toLocaleString()}</div>
              <div><b>API Key:</b> <span style="font-family:monospace;color:var(--text-dim);">${(g.config && g.config.apiKey) ? g.config.apiKey.substring(0, 14) + '...' : 'Not Configured'}</span></div>
              <div><b>Processing Fee:</b> ${fee}%</div>
            `)}
          </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border);padding-top:14px;margin-top:10px;gap:8px;flex-wrap:wrap;">
          <div>
            <span class="badge badge-${isActive ? 'success' : 'gray'}">
              ${isActive ? '<i class=\"fa-solid fa-circle-check\"></i> ACTIVE & LIVE' : '<i class=\"fa-solid fa-ban\"></i> OFFLINE'}
            </span>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <button class="btn btn-secondary btn-sm" onclick="AdminApp.openGatewayConfigModal('${esc(g.id)}')">
              <i class="fa-solid fa-gear"></i> Configure
            </button>
            <button class="btn btn-sm ${isActive ? 'btn-danger' : 'btn-primary'}" onclick="AdminApp.toggleGatewayActiveService('${esc(g.id)}')">
              ${isActive ? 'Take Offline' : 'Set Active'}
            </button>
          </div>
        </div>
      </div>
      `;
    }).join('');
  }

  // --- Actions & Modal Handlers ---

  // User Balance Editing Modal
  let editingUserEmail = null;
  function openEditBalanceModal(email) {
    if (denyWrite()) return;
    editingUserEmail = email;
    const users = Store.get('users', {});
    const u = users[email];
    if (!u) return;

    document.getElementById('editBalUserName').textContent = u.name;
    document.getElementById('editBalCurrentVal').textContent = money(u.balance);
    document.getElementById('editBalAmount').value = '';
    document.getElementById('editBalAction').value = 'add';

    openModal('modalEditBalance');
  }

  // --- Create User Modal Handlers ---
  function openCreateUserModal() {
    if (denyWrite()) return;
    const nameEl = document.getElementById('newUserName');
    const emailEl = document.getElementById('newUserEmail');
    const phoneEl = document.getElementById('newUserPhone');
    const passEl = document.getElementById('newUserPass');
    const balEl = document.getElementById('newUserBalance');
    const bonEl = document.getElementById('newUserBonus');
    const vipEl = document.getElementById('newUserVip');
    const statusEl = document.getElementById('newUserStatus');
    const kycEl = document.getElementById('newUserKycStep');
    const subSel = document.getElementById('newUserSubadmin');

    if (nameEl) nameEl.value = '';
    if (emailEl) emailEl.value = '';
    if (phoneEl) phoneEl.value = '';
    if (passEl) passEl.value = 'Rovixo' + Math.floor(1000 + Math.random() * 9000) + '!';
    if (balEl) balEl.value = '0.00';
    if (bonEl) bonEl.value = '0.00';
    if (vipEl) vipEl.value = '0';
    if (statusEl) statusEl.value = 'active';
    if (kycEl) kycEl.value = '0';

    if (subSel) {
      subSel.innerHTML = '<option value="">Direct / Organic (No Subadmin)</option>';
      const subs = Store.get('admin_subadmins', []);
      subs.forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = `${s.name} (${s.code || s.agent_code || 'SUB'})`;
        subSel.appendChild(opt);
      });
    }

    openModal('modalCreateUser');
  }

  function generateNewUserPassword() {
    const passEl = document.getElementById('newUserPass');
    if (passEl) {
      passEl.value = 'Rovixo' + Math.floor(1000 + Math.random() * 9000) + '!';
    }
  }

  async function saveCreateUser() {
    if (denyWrite()) return;
    const name = document.getElementById('newUserName')?.value.trim();
    const email = document.getElementById('newUserEmail')?.value.trim().toLowerCase();
    const phone = document.getElementById('newUserPhone')?.value.trim();
    const pass = document.getElementById('newUserPass')?.value.trim();
    const bal = parseFloat(document.getElementById('newUserBalance')?.value) || 0;
    const bon = parseFloat(document.getElementById('newUserBonus')?.value) || 0;
    const vip = parseInt(document.getElementById('newUserVip')?.value) || 0;
    const status = document.getElementById('newUserStatus')?.value || 'active';
    const kycStep = parseInt(document.getElementById('newUserKycStep')?.value) || 0;
    const subId = document.getElementById('newUserSubadmin')?.value ? parseInt(document.getElementById('newUserSubadmin').value) : null;

    if (!name || !email) {
      showToast('Name and Email are required.', 'error');
      return;
    }

    const btn = document.getElementById('btnSaveCreateUser');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Creating...'; }

    try {
      const res = await fetch('../api/admin.php?action=create_user', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name, email, phone, password: pass, balance: bal, bonus_balance: bon,
          vip, status, kyc_step: kycStep, referred_by: subId
        })
      });
      const data = await res.json();
      if (data && data.ok) {
        closeModal('modalCreateUser');
        showToast(data.msg || `User ${name} created successfully!`, 'success');
        await loadUsersFromDb();
        await renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to create user.', 'error');
      }
    } catch(e) {
      showToast('Network error creating user: ' + (e && e.message ? e.message : ''), 'error');
    } finally {
      if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
    }
  }

  // Full User Info & Balance Modal Handlers (MySQL Database Connected)
  let editingFullUserObj = null;

  async function openEditUserFullModal(userIdOrEmail) {
    if (denyWrite()) return;
    let u = cachedDbUsers.find(x => String(x.id) === String(userIdOrEmail) || x.email === userIdOrEmail);
    if (!u) {
      const allUsers = Store.get('users', {});
      u = allUsers[userIdOrEmail] || Object.values(allUsers).find(x => String(x.id) === String(userIdOrEmail));
    }

    if (!u) {
      try {
        const url = typeof userIdOrEmail === 'number' || !isNaN(userIdOrEmail) 
          ? `../api/admin.php?action=get_user&user_id=${userIdOrEmail}`
          : `../api/admin.php?action=get_user&email=${encodeURIComponent(userIdOrEmail)}`;
        const res = await fetch(url);
        const data = await res.json();
        if (data && data.ok && data.user) {
          u = data.user;
        }
      } catch (e) {}
    }

    if (!u) {
      showToast('Could not load user data', 'error');
      return;
    }

    editingFullUserObj = u;

    document.getElementById('editFullUserId').value = u.id || '';
    document.getElementById('editFullUserName').value = u.name || '';
    document.getElementById('editFullUserEmail').value = u.email || '';
    document.getElementById('editFullUserPhone').value = u.phone || '';
    document.getElementById('editFullUserStatus').value = u.status || 'active';
    document.getElementById('editFullCurrentBal').textContent = money(u.balance);
    document.getElementById('editFullBalAction').value = 'set';
    document.getElementById('editFullBalAmount').value = parseFloat(u.balance) || 0;
    document.getElementById('editFullUserBonus').value = parseFloat(u.bonus_balance) || 0;
    document.getElementById('editFullUserVip').value = u.vip ? '1' : '0';
    document.getElementById('editFullUserPass').value = '';
    document.getElementById('editFullUserKycStep').value = u.kyc_step !== undefined ? String(u.kyc_step) : '0';
    document.getElementById('editFullUserKycStatus').value = u.kyc_status || 'unverified';
    document.getElementById('editFullUserKycNotes').value = u.kyc_notes || '';

    // Populate subadmin select
    const subSelect = document.getElementById('editFullUserSubadmin');
    if (subSelect) {
      const subadmins = Store.get('admin_subadmins', []);
      let opts = '<option value="">Direct / Organic (No Subadmin)</option>';
      subadmins.forEach(s => {
        opts += `<option value="${s.id}">${esc(s.name)} (${esc(s.code)})</option>`;
      });
      subSelect.innerHTML = opts;
      subSelect.value = u.referred_by || '';
    }

    openModal('modalEditUserFull');
  }

  function onEditFullBalActionChanged() {
    if (!editingFullUserObj) return;
    const action = document.getElementById('editFullBalAction')?.value;
    const amtEl = document.getElementById('editFullBalAmount');
    if (!amtEl) return;
    if (action === 'set') {
      amtEl.value = parseFloat(editingFullUserObj.balance) || 0;
      amtEl.placeholder = 'Exact balance';
    } else if (action === 'add') {
      amtEl.value = '';
      amtEl.placeholder = 'Amount to add (+)';
    } else if (action === 'deduct') {
      amtEl.value = '';
      amtEl.placeholder = 'Amount to deduct (-)';
    }
  }

  async function saveEditUserFull() {
    if (denyWrite()) return;
    const userId = parseInt(document.getElementById('editFullUserId')?.value);
    const name = document.getElementById('editFullUserName')?.value.trim();
    const email = document.getElementById('editFullUserEmail')?.value.trim();
    const phone = document.getElementById('editFullUserPhone')?.value.trim();
    const status = document.getElementById('editFullUserStatus')?.value;
    const vip = parseInt(document.getElementById('editFullUserVip')?.value) || 0;
    const bonusBalance = parseFloat(document.getElementById('editFullUserBonus')?.value) || 0;
    const referredBy = document.getElementById('editFullUserSubadmin')?.value ? parseInt(document.getElementById('editFullUserSubadmin').value) : 0;
    const balAction = document.getElementById('editFullBalAction')?.value || 'set';
    const balAmt = parseFloat(document.getElementById('editFullBalAmount')?.value);
    const pass = document.getElementById('editFullUserPass')?.value.trim();
    const kycStep = parseInt(document.getElementById('editFullUserKycStep')?.value || '0', 10);
    const kycStatus = document.getElementById('editFullUserKycStatus')?.value || 'unverified';
    const kycNotes = document.getElementById('editFullUserKycNotes')?.value.trim() || '';

    if (!userId) {
      showToast('Missing valid User ID', 'error');
      return;
    }
    if (!name || !email) {
      showToast('Player name and email are required', 'warning');
      return;
    }

    const payload = {
      user_id: userId,
      name: name,
      email: email,
      phone: phone,
      status: status,
      vip: vip,
      bonus_balance: bonusBalance,
      referred_by: referredBy,
      balance_action: balAction,
      balance_adjustment: !isNaN(balAmt) ? balAmt : 0,
      kyc_step: kycStep,
      kyc_status: kycStatus,
      kyc_notes: kycNotes
    };

    if (pass && pass.length >= 6) {
      payload.password = pass;
    }

    try {
      const res = await fetch('../api/admin.php?action=update_user', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json();

      if (data && data.ok) {
        closeModal('modalEditUserFull');
        showToast(data.msg || `Updated user info & balance for ${name}`, 'success');
        await loadUsersFromDb();
        await renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to update user', 'danger');
      }
    } catch (e) {
      console.error('Error saving user edit:', e);
      showToast('Network error updating user', 'danger');
    }
  }

  async function saveEditBalance() {
    if (denyWrite()) return;
    if (!editingUserEmail) return;

    const action = document.getElementById('editBalAction').value;
    const amt = parseFloat(document.getElementById('editBalAmount').value);
    if (isNaN(amt) || amt <= 0) {
      showToast('Enter a valid amount greater than 0', 'error');
      return;
    }

    try {
      const res = await fetch('../api/admin.php?action=update_user', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          user_email: editingUserEmail,
          balance_action: action,
          balance_adjustment: amt
        })
      });
      const data = await res.json();

      if (data && data.ok) {
        closeModal('modalEditBalance');
        showToast(`Balance updated in database to ${money(data.balance)}!`, 'success');
        await loadUsersFromDb();
        await renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to update balance', 'danger');
      }
    } catch (e) {
      showToast('Network error updating balance', 'danger');
    }
  }

  // User Password Change Modal
  function openChangePasswordModal(email, userId) {
    if (denyWrite()) return;
    editingUserEmail = email;
    const u = cachedDbUsers.find(x => x.email === email || (userId && x.id === userId)) || (Store.get('users', {}))[email];
    if (!u) return;

    document.getElementById('changePwUserName').textContent = u.name;
    document.getElementById('changePwNewPass').value = '';

    openModal('modalChangePassword');
  }

  async function saveChangePassword() {
    if (denyWrite()) return;
    if (!editingUserEmail) return;

    const newPass = document.getElementById('changePwNewPass').value.trim();
    if (newPass.length < 6) {
      showToast('Password must be at least 6 characters long', 'error');
      return;
    }

    try {
      const res = await fetch('../api/admin.php?action=update_user', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          user_email: editingUserEmail,
          password: newPass
        })
      });
      const data = await res.json();

      if (data && data.ok) {
        closeModal('modalChangePassword');
        showToast(`Password successfully updated in database for ${editingUserEmail}`, 'success');
        await loadUsersFromDb();
        await renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to update password', 'danger');
      }
    } catch (e) {
      showToast('Network error updating password', 'danger');
    }
  }

  async function toggleUserBanDb(userIdOrEmail) {
    if (denyWrite()) return;
    const u = cachedDbUsers.find(x => String(x.id) === String(userIdOrEmail) || x.email === userIdOrEmail) || (Store.get('users', {}))[userIdOrEmail];
    if (!u) return;

    const newStatus = u.status === 'banned' ? 'active' : 'banned';

    try {
      const res = await fetch('../api/admin.php?action=update_user', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          user_id: u.id,
          user_email: u.email,
          status: newStatus
        })
      });
      const data = await res.json();

      if (data && data.ok) {
        showToast(`User ${u.name} status updated to ${newStatus}`, 'info');
        await loadUsersFromDb();
        await renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to toggle ban status', 'danger');
      }
    } catch (e) {
      showToast('Network error toggling ban status', 'danger');
    }
  }

  // 3-Stage KYC Approval / Rejection Handlers
  async function approveKycStage(userId, stage) {
    if (denyWrite()) return;
    if (!confirm(`Are you sure you want to approve Stage ${stage} verification for this user?`)) return;

    try {
      const res = await fetch('../api/admin.php?action=approve_kyc_stage', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: userId })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || `Stage ${stage} approved successfully!`, 'success');
        await loadUsersFromDb();
        await renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to approve stage', 'danger');
      }
    } catch (e) {
      console.error('Error approving KYC stage:', e);
      showToast('Network error approving verification stage', 'danger');
    }
  }

  async function rejectKycStage(userId) {
    if (denyWrite()) return;
    const reason = prompt('Please enter a reason for declining this verification stage:', 'Document or stage verification criteria not met');
    if (reason === null) return;

    try {
      const res = await fetch('../api/admin.php?action=reject_kyc_stage', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: userId, reason: reason })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || 'Verification stage rejected', 'info');
        await loadUsersFromDb();
        await renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to decline stage', 'danger');
      }
    } catch (e) {
      console.error('Error rejecting KYC stage:', e);
      showToast('Network error rejecting verification stage', 'danger');
    }
  }

  // Deposit Actions: Approve / Decline
  async function approveDeposit(depId) {
    if (denyWrite()) return;
    const deposits = Store.get('admin_deposits', []);
    const d = deposits.find(x => x.id === depId || String(x.numericId) === String(depId));
    if (!d || d.status !== 'pending') return;

    const refInfo = d.ref ? `Transaction Reference: ${d.ref}` : 'WARNING: Customer has NOT submitted a transaction reference yet!';
    if (!confirm(`Confirm approval of ${money(d.amount)} (${d.method}) for ${d.userName}?\n\n${refInfo}\n\nHave you verified this payment in your Mobile Money statement?`)) {
      return;
    }

    try {
      const res = await fetch('../api/admin.php?action=approve_deposit', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ deposit_id: d.numericId || depId })
      });
      const data = await res.json();
      if (!data.ok) {
        showToast(data.msg || 'Approval error', 'danger');
        return;
      }
    } catch(e) {
      showToast('Network/server error approving deposit. Balance was not modified.', 'danger');
      return;
    }

    d.status = 'approved';
    d.resolvedAt = Date.now();

    // Credit user's balance in bs_users
    const users = Store.get('users', {});
    if (users[d.userEmail]) {
      users[d.userEmail].balance += d.amount;
      Store.set('users', users);
    }

    Store.set('admin_deposits', deposits);
    showToast(`Deposit ${d.id} approved! Credited ${money(d.amount)} to ${d.userName}`, 'success');
    await syncDbMatchesAndTeams();
    renderDepositRequestView();
    renderDepositHistoryView();
    updateNavBadges();
  }

  let decliningDepositId = null;
  function openDeclineDepositModal(depId) {
    if (denyWrite()) return;
    decliningDepositId = depId;
    document.getElementById('declineReasonInput').value = '';
    openModal('modalDeclineDeposit');
  }

  async function confirmDeclineDeposit() {
    if (denyWrite()) return;
    if (!decliningDepositId) return;
    const reason = document.getElementById('declineReasonInput').value.trim() || 'Payment verification failed.';

    const deposits = Store.get('admin_deposits', []);
    const d = deposits.find(x => x.id === decliningDepositId || String(x.numericId) === String(decliningDepositId));
    if (!d) return;

    try {
      await fetch('../api/admin.php?action=decline_deposit', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ deposit_id: d.numericId || decliningDepositId, reason: reason })
      });
    } catch(e) {}

    d.status = 'declined';
    d.declineReason = reason;
    d.resolvedAt = Date.now();
    Store.set('admin_deposits', deposits);

    closeModal('modalDeclineDeposit');
    showToast(`Deposit ${d.id} declined.`, 'info');
    await syncDbMatchesAndTeams();
    renderDepositRequestView();
    renderDepositHistoryView();
    updateNavBadges();
  }

  // Withdrawal Actions: Approve & Decline
  let decliningWithdrawalId = null;
  function openDeclineWithdrawalModal(wthId) {
    if (denyWrite()) return;
    decliningWithdrawalId = wthId;
    const input = document.getElementById('declineWithdrawalReasonInput');
    if (input) input.value = '';
    openModal('modalDeclineWithdrawal');
  }

  const declineWithdrawal = openDeclineWithdrawalModal;

  async function approveWithdrawal(wthId) {
    if (denyWrite()) return;
    const withdrawals = Store.get('admin_withdrawals', []);
    const w = withdrawals.find(x => x.id === wthId || String(x.numericId) === String(wthId));
    if (!w || w.status !== 'pending') return;

    try {
      const res = await fetch('../api/admin.php?action=approve_withdrawal', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ withdrawal_id: w.numericId || wthId })
      });
      const data = await res.json();
      if (!data.ok) {
        showToast(data.msg || 'Approval error', 'error');
        return;
      }
    } catch(e) {}

    w.status = 'approved';
    w.resolvedAt = Date.now();
    Store.set('admin_withdrawals', withdrawals);

    showToast(`Payout of ${money(w.net)} approved for ${w.userName} via ${w.method}`, 'success');
    await syncDbMatchesAndTeams();
    renderWithdrawalsView();
    updateNavBadges();
  }

  async function confirmDeclineWithdrawal() {
    if (denyWrite()) return;
    if (!decliningWithdrawalId) return;
    const reason = (document.getElementById('declineWithdrawalReasonInput')?.value || '').trim() || 'Withdrawal declined by administrator.';

    const withdrawals = Store.get('admin_withdrawals', []);
    const w = withdrawals.find(x => x.id === decliningWithdrawalId || String(x.numericId) === String(decliningWithdrawalId));
    if (!w) return;

    try {
      const res = await fetch('../api/admin.php?action=decline_withdrawal', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ withdrawal_id: w.numericId || decliningWithdrawalId, reason: reason })
      });
      const data = await res.json();
      if (!data.ok) {
        showToast(data.msg || 'Decline error', 'error');
        return;
      }
    } catch(e) {}

    w.status = 'declined';
    w.reviewNote = reason;
    w.resolvedAt = Date.now();

    // Refund amount back to user's balance
    const users = Store.get('users', {});
    if (users[w.userEmail]) {
      users[w.userEmail].balance += w.amount;
      Store.set('users', users);
    }

    Store.set('admin_withdrawals', withdrawals);
    closeModal('modalDeclineWithdrawal');
    showToast(`Withdrawal declined. Refunded ${money(w.amount)} back to user balance.`, 'info');
    await syncDbMatchesAndTeams();
    renderWithdrawalsView();
    updateNavBadges();
  }

  // Settle User Bet (Won / Lost / Void)
  function settleBet(betId, outcome) {
    if (denyWrite()) return;
    const bets = Store.get('admin_bets', []);
    const b = bets.find(x => x.id === betId);
    if (!b || b.status !== 'pending') return;

    b.status = outcome;
    b.settledAt = Date.now();

    const users = Store.get('users', {});
    const u = users[b.userEmail];

    if (outcome === 'won' && u) {
      u.balance += b.returnAmt;
      showToast(`Bet won! Credited ${money(b.returnAmt)} to ${b.userName}`, 'success');
    } else if (outcome === 'void' && u) {
      u.balance += b.stake;
      showToast(`Bet voided. Refunded stake ${money(b.stake)} to ${b.userName}`, 'info');
    } else {
      showToast(`Bet marked as lost.`, 'info');
    }

    if (u) Store.set('users', users);
    Store.set('admin_bets', bets);
    renderPendingBetsView();
  }

  // Support replies
  function selectSupportTicket(id) {
    selectedTicketId = id;
    renderSupportView();
  }

  function sendSupportReply() {
    const input = document.getElementById('adminReplyInput');
    if (!input) return;
    const text = input.value.trim();
    if (!text) return;

    const tickets = Store.get('admin_tickets', []);
    const t = tickets.find(x => x.id === selectedTicketId);
    if (!t) return;

    t.messages.push({ sender: 'admin', text, time: Date.now() });
    Store.set('admin_tickets', tickets);
    input.value = '';
    renderActiveTicketChat();
    showToast('Reply sent to customer', 'success');
  }

  function toggleTicketStatus(id) {
    const tickets = Store.get('admin_tickets', []);
    const t = tickets.find(x => x.id === id);
    if (!t) return;

    t.status = t.status === 'resolved' ? 'open' : 'resolved';
    Store.set('admin_tickets', tickets);
    renderSupportView();
    showToast(`Ticket status changed to ${t.status}`, 'info');
  }

  // Traffic Guard: Block / Unblock IP
  function openBlockIpModal() {
    document.getElementById('blockIpAddress').value = '';
    document.getElementById('blockIpReason').value = 'Suspected malicious DDoS payload';
    openModal('modalBlockIp');
  }

  function confirmBlockIp() {
    if (denyWrite()) return;
    const ip = document.getElementById('blockIpAddress').value.trim();
    const reason = document.getElementById('blockIpReason').value.trim() || 'Manually blocked by administrator';
    if (!/^[0-9a-fA-F:.]{3,45}$/.test(ip)) {
      showToast('Enter a valid IP address', 'error');
      return;
    }
    const sec = loadGuard();
    if (gIsBanned(sec, ip)) { showToast(`IP ${ip} is already banned`, 'info'); return; }
    sec.threats.unshift({ type: 'MANUAL_BLOCK', ip, uri: '-', details: reason, ts: Date.now() });
    Store.set('admin_security', sec);
    banIp(ip, reason);
    closeModal('modalBlockIp');
    document.getElementById('blockIpAddress').value = '';
    document.getElementById('blockIpReason').value = '';
  }

  function unblockIp(ip) {
    if (denyWrite()) return;
    const sec = loadGuard();
    sec.blockedIps = sec.blockedIps.filter(x => x.ip !== ip);
    Store.set('admin_security', sec);
    showToast(`IP ${ip} unbanned`, 'info');
    renderGuardLive();
  }

  // Subadmin Management
  function openCreateSubadminModal() {
    document.getElementById('subadminName').value = '';
    document.getElementById('subadminEmail').value = '';
    document.getElementById('subadminPhone').value = '';
    document.getElementById('subadminCode').value = 'SUB-' + Math.random().toString(36).substring(2, 6).toUpperCase();
    document.getElementById('subadminPass').value = 'agent123';
    document.getElementById('subadminCommission').value = 15;
    document.getElementById('subadminColor').value = '#0284c7';
    document.getElementById('subadminColorCode').value = '#0284c7';
    openModal('modalCreateSubadmin');
  }

  async function reloadSubadminsFromDb() {
    try {
      const res = await fetch('../api/admin.php?action=subadmins&_t=' + Date.now(), { cache: 'no-store' });
      const data = await res.json();
      if (data && data.ok && Array.isArray(data.subadmins)) {
        const dbSubadmins = data.subadmins.map(s => ({
          id: s.id,
          name: s.name,
          email: s.email,
          phone: s.phone || '',
          code: s.agent_code,
          color: s.color_hex || '#0284c7',
          commissionPct: parseFloat(s.commission_pct || 15),
          status: s.status || 'active',
          referralLink: s.referral_link,
          totalMembers: parseInt(s.total_members || 0)
        }));
        Store.set('admin_subadmins', dbSubadmins);
        return dbSubadmins;
      }
    } catch (e) {
      console.warn('Error reloading subadmins from DB:', e);
    }
    return Store.get('admin_subadmins', []);
  }

  async function saveNewSubadmin() {
    if (denyWrite()) return;
    const name = document.getElementById('subadminName').value.trim();
    const email = document.getElementById('subadminEmail').value.trim();
    const phone = document.getElementById('subadminPhone').value.trim();
    const code = document.getElementById('subadminCode').value.trim().toUpperCase();
    const pass = document.getElementById('subadminPass')?.value.trim() || 'agent123';
    const commissionPct = parseFloat(document.getElementById('subadminCommission').value) || 15;
    const color = document.getElementById('subadminColor')?.value || '#0284c7';

    if (!name || !email || !code) {
      showToast('Fill in all required fields (Name, Email, Agent Code)', 'error');
      return;
    }

    try {
      const res = await fetch('../api/admin.php?action=create_subadmin', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name, email, phone, code, pass,
          commission_pct: commissionPct,
          color_hex: color
        })
      });
      const data = await res.json();
      if (data && data.ok) {
        closeModal('modalCreateSubadmin');
        showToast(`Subadmin ${name} (${code}) created and saved to database!`, 'success');
        await reloadSubadminsFromDb();
        renderSubadminView();
        renderDashboardView();
        renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to create subadmin', 'error');
      }
    } catch (e) {
      showToast('Error communicating with server to create subadmin', 'error');
    }
  }

  function openEditSubadminModal(id) {
    const subadmins = Store.get('admin_subadmins', []);
    const s = subadmins.find(x => String(x.id) === String(id) || x.code === id);
    if (!s) return;

    document.getElementById('editSubadminId').value = s.id;
    document.getElementById('editSubadminName').value = s.name;
    document.getElementById('editSubadminEmail').value = s.email;
    document.getElementById('editSubadminPhone').value = s.phone || '';
    document.getElementById('editSubadminCode').value = s.code;
    document.getElementById('editSubadminPass').value = s.pass || 'agent123';
    document.getElementById('editSubadminCommission').value = s.commissionPct || 15;
    document.getElementById('editSubadminColor').value = s.color || '#0284c7';
    document.getElementById('editSubadminColorCode').value = s.color || '#0284c7';

    openModal('modalEditSubadmin');
  }

  async function saveEditSubadmin() {
    if (denyWrite()) return;
    const id = document.getElementById('editSubadminId').value;
    const name = document.getElementById('editSubadminName').value.trim();
    const email = document.getElementById('editSubadminEmail').value.trim();
    const phone = document.getElementById('editSubadminPhone').value.trim();
    const code = document.getElementById('editSubadminCode').value.trim().toUpperCase();
    const commissionPct = parseFloat(document.getElementById('editSubadminCommission').value) || 15;
    const color = document.getElementById('editSubadminColor').value || '#0284c7';
    const pass = document.getElementById('editSubadminPass')?.value.trim();

    try {
      const payload = {
        id: id,
        name, email, phone, code,
        commission_pct: commissionPct,
        color_hex: color
      };
      if (pass) payload.pass = pass;

      const res = await fetch('../api/admin.php?action=update_subadmin', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (data && data.ok) {
        closeModal('modalEditSubadmin');
        showToast(`Subadmin ${name} updated successfully!`, 'success');
        await reloadSubadminsFromDb();
        renderSubadminView();
        renderDashboardView();
        renderUsersView();
        renderDepositRequestView();
        renderDepositHistoryView();
      } else {
        showToast((data && data.msg) || 'Failed to update subadmin', 'error');
      }
    } catch (e) {
      showToast('Error communicating with server to update subadmin', 'error');
    }
  }

  async function deleteSubadmin(id, name) {
    if (denyWrite()) return;
    const dispName = name ? ` "${name}"` : '';
    if (!confirm(`Are you sure you want to delete subadmin${dispName}? This action cannot be undone.`)) {
      return;
    }

    try {
      const res = await fetch('../api/admin.php?action=delete_subadmin', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(`Subadmin${dispName} deleted successfully.`, 'success');
        await reloadSubadminsFromDb();
        renderSubadminView();
        renderDashboardView();
        renderUsersView();
      } else {
        showToast((data && data.msg) || 'Failed to delete subadmin', 'error');
      }
    } catch (e) {
      showToast('Error communicating with server to delete subadmin', 'error');
    }
  }

  // Team Management: Add Custom Team with Direct Emblem Upload & SVG Generator
  let addEmblemFileObj = null;
  let addEmblemBase64 = null;
  let editEmblemFileObj = null;
  let editEmblemBase64 = null;

  function previewEmblemUpload(input, mode) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      const reader = new FileReader();
      reader.onload = function(e) {
        if (mode === 'edit') {
          editEmblemFileObj = file;
          editEmblemBase64 = e.target.result;
          const prevEl = document.getElementById('editTeamEmblemPreview');
          if (prevEl) {
            prevEl.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:52px;height:52px;max-width:52px;max-height:52px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,0.06);padding:3px;box-shadow:0 3px 8px rgba(0,0,0,0.35);">`;
          }
        } else {
          addEmblemFileObj = file;
          addEmblemBase64 = e.target.result;
          const prevEl = document.getElementById('teamEmblemPreview');
          if (prevEl) {
            prevEl.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:52px;height:52px;max-width:52px;max-height:52px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,0.06);padding:3px;box-shadow:0 3px 8px rgba(0,0,0,0.35);">`;
          }
        }
      };
      reader.readAsDataURL(file);
    }
  }

  function openAddTeamModal(defaultSport) {
    addEmblemFileObj = null;
    addEmblemBase64 = null;
    const fileInput = document.getElementById('teamEmblemFile');
    if (fileInput) fileInput.value = '';

    document.getElementById('teamName').value = '';
    document.getElementById('teamShort').value = '';
    document.getElementById('teamSport').value = defaultSport || (teamSportFilter !== 'all' ? teamSportFilter : 'football');
    document.getElementById('teamShape').value = 'shield';
    document.getElementById('teamColor1').value = '#0ab646';
    document.getElementById('teamColor2').value = '#ffffff';
    document.getElementById('teamCountry').value = 'Ghana';
    document.getElementById('teamLeague').value = 'Ghana Premier League';
    updateTeamEmblemPreview();
    openModal('modalAddTeam');
  }

  function updateTeamEmblemPreview() {
    if (addEmblemBase64) {
      const prevEl = document.getElementById('teamEmblemPreview');
      if (prevEl) {
        prevEl.innerHTML = `<img src="${addEmblemBase64}" alt="Preview" style="width:52px;height:52px;max-width:52px;max-height:52px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,0.06);padding:3px;box-shadow:0 3px 8px rgba(0,0,0,0.35);">`;
      }
      return;
    }
    const name = document.getElementById('teamName')?.value || 'Team';
    const short = document.getElementById('teamShort')?.value || 'TEM';
    const sport = document.getElementById('teamSport')?.value || 'football';
    const shape = document.getElementById('teamShape')?.value || 'shield';
    const c1 = document.getElementById('teamColor1')?.value || '#0ab646';
    const c2 = document.getElementById('teamColor2')?.value || '#ffffff';

    const prevEl = document.getElementById('teamEmblemPreview');
    if (prevEl) {
      prevEl.innerHTML = generateTeamEmblemSvg(name, short, sport, shape, c1, c2);
    }
  }

  async function saveCustomTeam() {
    const name = document.getElementById('teamName').value.trim();
    const short = document.getElementById('teamShort').value.trim().toUpperCase();
    const sport = document.getElementById('teamSport').value;
    const shape = document.getElementById('teamShape').value;
    const primaryColor = document.getElementById('teamColor1').value;
    const secondaryColor = document.getElementById('teamColor2').value;
    const country = document.getElementById('teamCountry').value.trim() || 'Ghana';
    const league = document.getElementById('teamLeague').value.trim() || 'Premier League';

    if (!name || !short) {
      showToast('Enter team name and abbreviation', 'error');
      return;
    }

    const formData = new FormData();
    formData.append('name', name);
    formData.append('abbreviation', short);
    formData.append('sport', sport);
    formData.append('primary_color', primaryColor);
    formData.append('text_color', secondaryColor);

    if (addEmblemFileObj) {
      formData.append('emblem', addEmblemFileObj);
    } else if (addEmblemBase64) {
      formData.append('emblem_base64', addEmblemBase64);
    }

    try {
      const res = await fetch('../api/matches.php?action=add_team', {
        method: 'POST',
        body: formData
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(`Team ${name} created with emblem!`, 'success');
        closeModal('modalAddTeam');
        addEmblemFileObj = null;
        addEmblemBase64 = null;
        await syncDbMatchesAndTeams();
        renderTeamsView();
      } else {
        showToast((data && data.msg) || 'Failed to create team', 'error');
      }
    } catch (e) {
      showToast('Error connecting to server', 'error');
    }
  }

  function openEditTeamModal(id) {
    const teams = Store.get('admin_teams', []);
    const t = teams.find(x => String(x.id) === String(id));
    if (!t) return;

    editEmblemFileObj = null;
    editEmblemBase64 = null;

    document.getElementById('editTeamId').value = t.id;
    document.getElementById('editTeamName').value = t.name || '';
    document.getElementById('editTeamShort').value = t.short || '';
    document.getElementById('editTeamSport').value = t.sport || 'football';
    document.getElementById('editTeamColor1').value = t.primaryColor || '#0ab646';
    document.getElementById('editTeamColor2').value = t.secondaryColor || '#ffffff';

    const fileInput = document.getElementById('editTeamEmblemFile');
    if (fileInput) fileInput.value = '';

    const prevEl = document.getElementById('editTeamEmblemPreview');
    if (prevEl) {
      if (t.logo_url) {
        const src = (t.logo_url.startsWith('http://') || t.logo_url.startsWith('https://')) ? t.logo_url : `../${t.logo_url}`;
        prevEl.innerHTML = `<img src="${esc(src)}" alt="${esc(t.name)}" style="width:52px;height:52px;max-width:52px;max-height:52px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,0.06);padding:3px;">`;
      } else {
        prevEl.innerHTML = generateTeamEmblemSvg(t.name, t.short, t.sport, 'shield', t.primaryColor || '#0ab646', t.secondaryColor || '#ffffff');
      }
    }
    openModal('modalEditTeam');
  }

  async function saveEditedTeam() {
    const id = document.getElementById('editTeamId').value;
    const name = document.getElementById('editTeamName').value.trim();
    const short = document.getElementById('editTeamShort').value.trim().toUpperCase();
    const sport = document.getElementById('editTeamSport').value;
    const primaryColor = document.getElementById('editTeamColor1').value;
    const secondaryColor = document.getElementById('editTeamColor2').value;

    if (!name || !short) {
      showToast('Enter team name and abbreviation', 'error');
      return;
    }

    const formData = new FormData();
    formData.append('team_id', id);
    formData.append('name', name);
    formData.append('abbreviation', short);
    formData.append('sport', sport);
    formData.append('primary_color', primaryColor);
    formData.append('text_color', secondaryColor);

    if (editEmblemFileObj) {
      formData.append('emblem', editEmblemFileObj);
    } else if (editEmblemBase64) {
      formData.append('emblem_base64', editEmblemBase64);
    }

    try {
      const res = await fetch('../api/matches.php?action=edit_team', {
        method: 'POST',
        body: formData
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(`Team ${name} updated successfully!`, 'success');
        closeModal('modalEditTeam');
        editEmblemFileObj = null;
        editEmblemBase64 = null;
        await syncDbMatchesAndTeams();
        renderTeamsView();
      } else {
        showToast((data && data.msg) || 'Failed to update team', 'error');
      }
    } catch (e) {
      showToast('Error updating team', 'error');
    }
  }

  async function autoScheduleManualMatches() {
    const btn1 = document.getElementById('btnAutoSchedManual');
    const btn2 = document.getElementById('btnTeamMgmtAutoSched');
    const origHtml1 = btn1 ? btn1.innerHTML : '';
    const origHtml2 = btn2 ? btn2.innerHTML : '';
    if (btn1) {
      btn1.disabled = true;
      btn1.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Scheduling Manual Teams...';
    }
    if (btn2) {
      btn2.disabled = true;
      btn2.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Scheduling Manual Teams...';
    }
    try {
      const res = await fetch('../api/matches.php?action=auto_schedule_manual_teams&_t=' + Date.now(), {
        method: 'POST',
        cache: 'no-store'
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || `Successfully scheduled ${data.scheduled_matches} matches across next 2 days!`, 'success');
        await fetchMatchesOnlyFromDb();
        // Reset filters and transition directly to the Schedule view so the newly scheduled games are immediately visible
        schedSourceFilter = 'all';
        schedSportFilter = 'all';
        schedSearchQuery = '';
        schedVisibleCount = Math.max(SCHED_PAGE_SIZE, 100);
        const searchIn = document.getElementById('schedSearchInput');
        if (searchIn) searchIn.value = '';
        navigateTo('schedule');
        const pillAll = document.getElementById('pillSrcAll');
        if (pillAll) {
          document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
          pillAll.classList.add('active');
        }
        renderSchedSportFilters();
        renderScheduleView();
        syncDbMatchesAndTeams().catch(() => {});
      } else {
        showToast((data && (data.msg || data.error)) || 'Could not auto-schedule matches.', 'error');
      }
    } catch (err) {
      showToast('Failed to connect to scheduler: ' + (err && err.message ? err.message : 'Network error'), 'error');
    } finally {
      if (btn1) {
        btn1.disabled = false;
        btn1.innerHTML = origHtml1;
      }
      if (btn2) {
        btn2.disabled = false;
        btn2.innerHTML = origHtml2;
      }
    }
  }

  async function scheduleTodaysManualMatches() {
    const btn = document.getElementById('btnSchedTodayManual');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Scheduling Today\'s Matches...';
    }
    try {
      const res = await fetch('../api/matches.php?action=auto_schedule_manual_teams&range=today&_t=' + Date.now(), {
        method: 'POST',
        cache: 'no-store'
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || `Successfully scheduled ${data.scheduled_matches} manual matches for today!`, 'success');
        await fetchMatchesOnlyFromDb();
        schedSourceFilter = 'all';
        schedSportFilter = 'all';
        schedSearchQuery = '';
        schedVisibleCount = Math.max(SCHED_PAGE_SIZE, 100);
        const searchIn = document.getElementById('schedSearchInput');
        if (searchIn) searchIn.value = '';
        navigateTo('schedule');
        const pillAll = document.getElementById('pillSrcAll');
        if (pillAll) {
          document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
          pillAll.classList.add('active');
        }
        renderSchedSportFilters();
        renderScheduleView();
        syncDbMatchesAndTeams().catch(() => {});
      } else {
        showToast((data && (data.msg || data.error)) || 'Could not auto-schedule matches for today.', 'error');
      }
    } catch (err) {
      showToast('Failed to connect to scheduler: ' + (err && err.message ? err.message : 'Network error'), 'error');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  async function scheduleTodaysApiMatches() {
    const btn = document.getElementById('btnSchedTodayApi');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Pulling Today\'s API Games...';
    }
    showToast("Connecting to API-Sports and pulling today's matches...", 'info');
    try {
      const res = await fetch(`../api/matches.php?action=pull_api_sports&preset=today&per_day=30&replace=0&_t=` + Date.now());
      const rawText = await res.text();
      let data = null;
      try {
        data = JSON.parse(rawText);
      } catch (jsonErr) {
        console.error('Non-JSON response from API sync:', rawText);
        throw new Error('Server returned unexpected response. Please check server logs.');
      }
      if (data && data.ok) {
        showToast(data.msg || `Successfully pulled ${data.scheduled_matches} API football matches for today!`, 'success');
        await syncDbMatchesAndTeams();
        navigateTo('schedule');
        schedSourceFilter = 'all';
        schedSportFilter = 'all';
        const pillAll = document.getElementById('pillSrcAll');
        if (pillAll) {
          document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
          pillAll.classList.add('active');
        }
        renderSchedSportFilters();
        renderScheduleView();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to pull API matches for today.', 'error');
      }
    } catch (err) {
      showToast('Error communicating with API-Sports service' + (err && err.message ? ': ' + err.message : ''), 'error');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  async function pullApiSportsGames() {
    const btn1 = document.getElementById('btnPullApiSports');
    const btn2 = document.getElementById('btnPullApiSportsDirect');
    const origHtml1 = btn1 ? btn1.innerHTML : '';
    const origHtml2 = btn2 ? btn2.innerHTML : '';
    if (btn1) {
      btn1.disabled = true;
      btn1.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Pulling API Games...';
    }
    if (btn2) {
      btn2.disabled = true;
      btn2.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Pulling API Games...';
    }
    const preset = (document.getElementById('apiPresetSelect')?.value) || (document.getElementById('apiPresetSelectSched')?.value) || 'next_2_days';
    showToast(`Connecting to API-Sports and pulling random games (${preset.replace(/_/g, ' ')})...`, 'info');
    try {
      const res = await fetch(`../api/matches.php?action=pull_api_sports&preset=${encodeURIComponent(preset)}&per_day=15&replace=0`);
      const rawText = await res.text();
      let data = null;
      try {
        data = JSON.parse(rawText);
      } catch (jsonErr) {
        console.error('Non-JSON response from API sync:', rawText);
        throw new Error('Server returned unexpected response. Please check server logs.');
      }
      if (data && data.ok) {
        showToast(data.msg || `Successfully pulled ${data.scheduled_matches} API football matches!`, 'success');
        await syncDbMatchesAndTeams();
        navigateTo('schedule');
        schedSourceFilter = 'all';
        schedSportFilter = 'all';
        const pillAll = document.getElementById('pillSrcAll');
        if (pillAll) {
          document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
          pillAll.classList.add('active');
        }
        renderSchedSportFilters();
        renderScheduleView();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to pull API matches.', 'error');
      }
    } catch (err) {
      showToast('Error communicating with API-Sports service' + (err && err.message ? ': ' + err.message : ''), 'error');
    } finally {
      if (btn1) {
        btn1.disabled = false;
        btn1.innerHTML = origHtml1;
      }
      if (btn2) {
        btn2.disabled = false;
        btn2.innerHTML = origHtml2;
      }
    }
  }

  function deleteTeam(id) {
    if (denyWrite()) return;
    if (!confirm('Are you sure you want to delete this custom team?')) return;
    let teams = Store.get('admin_teams', []);
    const target = teams.find(t => String(t.id) === String(id));
    teams = teams.filter(t => String(t.id) !== String(id));
    Store.set('admin_teams', teams);
    selectedTeamIds.delete(String(id));
    updateSelectedTeamsToolbar();
    fetch('../api/matches.php?action=delete_team', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ team_id: id, team_name: target ? target.name : '' })
    }).catch(()=>{});
    showToast('Team removed.', 'info');
    renderTeamsView();
  }

  // Import API Fixtures into Match Schedule
  async function importSingleApiMatch(fixtureId) {
    if (denyWrite()) return;
    const item = API_FIXTURES.find(x => x.id === fixtureId);
    if (!item) return;

    let matches = Store.get('admin_matches', []);
    // Check if already imported
    const existing = matches.find(m => m.id === item.id);
    if (existing) {
      showToast('Fixture already exists in system match schedule', 'info');
      return;
    }

    const newMatch = buildMatchFromFixture(item);
    matches.push(newMatch);
    Store.set('admin_matches', matches);

    // Save scheduled API match to MySQL database
    try {
      const res = await fetch('../api/matches.php?action=schedule_match', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          home_name: item.home,
          away_name: item.away,
          league_name: item.league,
          sport: item.sport,
          source: 'api',
          status: 'scheduled',
          kickoff_at: new Date(item.kickoffTs).toISOString().slice(0, 19).replace('T', ' '),
          duration_minutes: 90,
          odds_home: item.odds[0],
          odds_draw: item.odds[1] || 3.20,
          odds_away: item.odds[2]
        })
      });
      const data = await res.json();
      if (data && data.ok && data.match_id) {
        newMatch.db_id = data.match_id;
        Store.set('admin_matches', Store.get('admin_matches', []).map(m => m.id === newMatch.id ? newMatch : m));
      }
      await syncDbMatchesAndTeams();
    } catch(e) {}

    showToast(`Imported ${item.home} vs ${item.away} from sports API to schedule!`, 'success');
    if (currentView === 'import-api') {
      renderImportApiView();
    } else {
      renderScheduleView();
    }
    updateNavBadges();
  }

  // Sport default configurations
  const SPORT_DEFAULTS = {
    football: { duration: 90, league: 'Friendly' },
    basketball: { duration: 48, league: 'Basketball League' },
    tennis: { duration: 120, league: 'Grand Slam Championship' },
    'ice-hockey': { duration: 60, league: 'National Hockey League' },
    volleyball: { duration: 105, league: 'Premier Volleyball League' },
    baseball: { duration: 160, league: 'Major League Baseball' },
    rugby: { duration: 80, league: 'World Rugby Championship' },
    cricket: { duration: 180, league: 'Premier Cricket Cup' },
    esports: { duration: 120, league: 'ESports Masters' },
    'formula-1': { duration: 90, league: 'Grand Prix World Series' }
  };

  function onManualMatchSportChanged(sportSlug) {
    const teams = (cachedDbTeams && cachedDbTeams.length) ? cachedDbTeams : Store.get('admin_teams', []);
    const sportTeams = teams.filter(t => (t.sport || 'football') === sportSlug);
    const homeSel = document.getElementById('manualMatchHomeSelect');
    const awaySel = document.getElementById('manualMatchAwaySelect');
    const durInput = document.getElementById('manualMatchDuration');
    const leagueInput = document.getElementById('manualMatchLeague');
    const sportMeta = getSportMeta(sportSlug);

    if (durInput) durInput.value = SPORT_DEFAULTS[sportSlug]?.duration || 90;
    if (leagueInput) leagueInput.value = (sportSlug === 'football') ? 'Friendly' : (SPORT_DEFAULTS[sportSlug]?.league || 'Premier League');

    const is2Way = ['basketball', 'baseball', 'tennis', 'volleyball', 'esports', 'formula-1'].includes(sportSlug);
    const drawGroup = document.getElementById('manualMatchDrawGroup');
    const oddsRow = document.getElementById('manualMatchOddsRow');
    if (drawGroup) drawGroup.style.display = is2Way ? 'none' : 'block';
    if (oddsRow) oddsRow.style.gridTemplateColumns = is2Way ? '1fr 1fr' : '1fr 1fr 1fr';

    if (!homeSel || !awaySel) return;

    if (sportTeams.length >= 2) {
      const opts = sportTeams.map(t => `<option value="${esc(t.name)}" data-team-id="${t.id}">${esc(t.name)} (${esc(t.short || t.abbreviation || 'TM')})</option>`).join('');
      homeSel.innerHTML = opts;
      awaySel.innerHTML = opts;
      awaySel.selectedIndex = 1;
    } else if (sportTeams.length === 1) {
      homeSel.innerHTML = `<option value="${esc(sportTeams[0].name)}" data-team-id="${sportTeams[0].id}">${esc(sportTeams[0].name)}</option>`;
      awaySel.innerHTML = `<option disabled selected>Need 1 more ${sportMeta.name} team (Create in Team Management)</option>`;
    } else {
      homeSel.innerHTML = `<option disabled selected>No ${sportMeta.name} teams found. Add in Team Management first.</option>`;
      awaySel.innerHTML = `<option disabled selected>No ${sportMeta.name} teams found.</option>`;
    }
  }

  // Match Schedule & Clock Controllers
  function openCreateManualMatchModal(sportSlug, homeId, awayId) {
    const teams = (cachedDbTeams && cachedDbTeams.length) ? cachedDbTeams : Store.get('admin_teams', []);
    if (teams.length < 2) {
      showToast('You must create at least 2 custom teams in Team Management first!', 'error');
      navigateTo('teams');
      return;
    }

    const sportSel = document.getElementById('manualMatchSportSelect');
    if (sportSel) {
      sportSel.innerHTML = ADMIN_SPORTS
        .filter(s => s.slug !== 'all')
        .map(s => `<option value="${s.slug}"><i class="fa-solid fa-${s.icon}"></i> ${s.name}</option>`)
        .join('');
      const defaultSport = sportSlug || ((schedSportFilter && schedSportFilter !== 'all') ? schedSportFilter : 'football');
      sportSel.value = defaultSport;
    }

    const activeSport = sportSel ? sportSel.value : (sportSlug || 'football');
    onManualMatchSportChanged(activeSport);

    if (homeId) {
      const hSel = document.getElementById('manualMatchHomeSelect');
      if (hSel) {
        const teamObj = teams.find(t => String(t.id) === String(homeId) || t.name === homeId);
        if (teamObj) hSel.value = teamObj.name;
      }
    }
    if (awayId) {
      const aSel = document.getElementById('manualMatchAwaySelect');
      if (aSel) {
        const teamObj = teams.find(t => String(t.id) === String(awayId) || t.name === awayId);
        if (teamObj) aSel.value = teamObj.name;
      }
    }

    const kEl = document.getElementById('manualMatchKickoff');
    if (kEl) {
      const futureTs = Date.now() + (2 * 3600 * 1000);
      kEl.value = toAccraInput(futureTs);
    }
    openModal('modalCreateManualMatch');
  }

  function openCreateManualMatchForTeam(teamId) {
    const teams = (cachedDbTeams && cachedDbTeams.length) ? cachedDbTeams : Store.get('admin_teams', []);
    const team = teams.find(t => String(t.id) === String(teamId));
    if (!team) return;
    openCreateManualMatchModal(team.sport || 'football', team.id);
  }

  async function saveManualMatch() {
    if (denyWrite()) return;
    const sportSelect = document.getElementById('manualMatchSportSelect');
    const sportSlug = sportSelect ? sportSelect.value : 'football';
    const homeSel = document.getElementById('manualMatchHomeSelect');
    const awaySel = document.getElementById('manualMatchAwaySelect');
    const home = homeSel ? homeSel.value : '';
    const away = awaySel ? awaySel.value : '';
    const homeOpt = homeSel ? homeSel.selectedOptions[0] : null;
    const awayOpt = awaySel ? awaySel.selectedOptions[0] : null;
    const homeTeamId = homeOpt ? homeOpt.getAttribute('data-team-id') : null;
    const awayTeamId = awayOpt ? awayOpt.getAttribute('data-team-id') : null;

    if (!home || !away || homeOpt?.disabled || awayOpt?.disabled) {
      showToast('Please select valid home and away teams for this sport.', 'error');
      return;
    }
    if (home === away) {
      showToast('Home team and Away team must be different!', 'error');
      return;
    }

    const league = document.getElementById('manualMatchLeague')?.value.trim() || ((sportSlug === 'football') ? 'Friendly' : 'League');
    const kickRaw = document.getElementById('manualMatchKickoff')?.value;
    if (!kickRaw) {
      showToast('Pick a valid kick-off date and time.', 'error');
      return;
    }
    const kickoffFormatted = kickRaw.replace('T', ' ') + (kickRaw.length === 16 ? ':00' : '');

    const is2Way = ['basketball', 'baseball', 'tennis', 'volleyball', 'esports', 'formula-1'].includes(sportSlug);
    const oH = parseFloat(document.getElementById('manualMatchOdd1')?.value) || 2.00;
    const oD = is2Way ? 0 : (parseFloat(document.getElementById('manualMatchOddX')?.value) || 3.20);
    const oA = parseFloat(document.getElementById('manualMatchOdd2')?.value) || 3.50;
    const durRaw = parseInt(document.getElementById('manualMatchDuration')?.value || 90);
    const duration = isNaN(durRaw) || durRaw < 20 ? (SPORT_DEFAULTS[sportSlug]?.duration || 90) : durRaw;

    const saveBtn = document.getElementById('btnSaveManualMatch');
    const origHtml = saveBtn ? saveBtn.innerHTML : '';
    if (saveBtn) {
      saveBtn.disabled = true;
      saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Adding Match...';
    }

    try {
      const res = await fetch('../api/matches.php?action=schedule_match', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          home_name: home,
          away_name: away,
          home_team_id: homeTeamId ? parseInt(homeTeamId) : 0,
          away_team_id: awayTeamId ? parseInt(awayTeamId) : 0,
          league_name: league,
          sport: sportSlug,
          kickoff_at: kickoffFormatted,
          duration_minutes: duration,
          source: 'manual',
          odds_home: oH,
          odds_draw: oD,
          odds_away: oA,
          status: 'scheduled'
        })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || `Created manual match: ${home} vs ${away} (${getSportMeta(sportSlug).name})`, 'success');
        closeModal('modalCreateManualMatch');
        lastCreatedMatchId = data.match_id ? String(data.match_id) : null;
        await fetchMatchesOnlyFromDb();
        schedSportFilter = 'all';
        schedSourceFilter = 'all';
        schedSearchQuery = '';
        schedVisibleCount = Math.max(SCHED_PAGE_SIZE, 100);
        const searchIn = document.getElementById('schedSearchInput');
        if (searchIn) searchIn.value = '';
        navigateTo('schedule');
        const pillAll = document.getElementById('pillSrcAll');
        if (pillAll) {
          document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
          pillAll.classList.add('active');
        }
        renderSchedSportFilters();
        renderScheduleView();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to schedule match.', 'error');
      }
    } catch (err) {
      showToast('Error communicating with database server: ' + (err && err.message ? err.message : err), 'error');
    } finally {
      if (saveBtn) {
        saveBtn.disabled = false;
        saveBtn.innerHTML = origHtml;
      }
    }
  }

  async function generate2DaySchedule() {
    const btn = document.getElementById('btnGenSchedule');
    const origHtml = btn ? btn.innerHTML : '<i class="fa-solid fa-rotate"></i> Global Multi-Sport Schedule';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generating 2-Day Schedule...';
    }
    try {
      const res = await fetch('../api/matches.php?action=auto_schedule_manual_teams&_t=' + Date.now(), {
        method: 'POST',
        cache: 'no-store'
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || `2-Day schedule generated! ${data.scheduled_matches} matches scheduled with real durations.`, 'success');
        await fetchMatchesOnlyFromDb();
        schedSourceFilter = 'all';
        schedSportFilter = 'all';
        schedSearchQuery = '';
        schedVisibleCount = Math.max(SCHED_PAGE_SIZE, 100);
        const pillAll = document.getElementById('pillSrcAll');
        if (pillAll) {
          document.querySelectorAll('#schedSourceFilterPills .pill-btn').forEach(p => p.classList.remove('active'));
          pillAll.classList.add('active');
        }
        renderSchedSportFilters();
        renderScheduleView();
      } else {
        showToast((data && (data.msg || data.error)) || 'Failed to generate schedule', 'error');
      }
    } catch (err) {
      showToast('Failed to connect to schedule generator', 'error');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  }

  function toggleMatchClock(id) {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === id);
    if (!m) return;

    if (m.status !== 'live') return;
    m.clockRunning = !m.clockRunning;
    Store.set('admin_matches', matches);
    fetch('../api/matches.php?action=update_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ match_id: id, status: 'live', clock: m.clock })
    }).catch(()=>{});
    showToast(`Clock for ${m.home} vs ${m.away} ${m.clockRunning ? 'resumed' : 'paused'}`, 'info');
    renderLiveMatchesView();
    updateNavBadges();
  }

  function startMatch(id) {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === id);
    if (!m || m.status !== 'scheduled') return;
    m.status = 'live';
    m.clock = m.clock || 0;
    m.clockRunning = true;
    Store.set('admin_matches', matches);
    fetch('../api/matches.php?action=update_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ match_id: id, status: 'live', clock: m.clock })
    }).catch(()=>{});
    showToast(`${m.home} vs ${m.away} kicked off — now in Live Matches`, 'success');
    renderScheduleView();
    updateNavBadges();
  }

  function stepMatchClock(id, mins) {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => String(x.id) === String(id));
    if (!m || m.status !== 'live') return;
    m.clock = Math.min(90, (m.clock || 0) + mins);
    // Fire any staged goals the skipped minutes passed over
    if (m.director && m.director.goalsStaged) {
      m.director.goalsStaged.forEach(stg => {
        if (!stg.triggered && stg.minute <= m.clock) {
          stg.triggered = true;
          if (stg.team === 'home') m.homeScore = (m.homeScore || 0) + 1; else m.awayScore = (m.awayScore || 0) + 1;
          showToast(`GOAL! ${stg.team === 'home' ? m.home : m.away} scored at ${stg.minute}'! (${m.homeScore} - ${m.awayScore})`, 'info');
        }
      });
    }
    if (m.clock >= 90) {
      m.status = 'finished';
      m.clockRunning = false;
      showToast(`Match Ended: ${m.home} ${m.homeScore || 0} - ${m.awayScore || 0} ${m.away}`, 'info');
    }
    Store.set('admin_matches', matches);
    fetch('../api/matches.php?action=update_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ match_id: id, clock: m.clock, score_home: m.homeScore, score_away: m.awayScore, status: m.status })
    }).catch(()=>{});
    renderScheduleView();
    renderLiveMatchesView();
    updateNavBadges();
  }

  function resetMatchClock(id) {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === id);
    if (!m) return;
    m.clock = 0;
    m.clockRunning = false;
    m.status = 'scheduled';
    // Manual matches replay from scratch: re-arm staged goals and clear the score they produced
    if (m.type === 'manual') {
      m.homeScore = 0;
      m.awayScore = 0;
      ((m.director && m.director.goalsStaged) || []).forEach(g => { g.triggered = false; });
    }
    Store.set('admin_matches', matches);
    fetch('../api/matches.php?action=update_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ match_id: id, clock: 0, score_home: 0, score_away: 0, status: 'scheduled' })
    }).catch(()=>{});
    showToast(`${m.home} vs ${m.away} reset to 0' and moved back to the Schedule`, 'info');
    renderScheduleView();
    renderLiveMatchesView();
    updateNavBadges();
  }

  function deleteMatch(id) {
    if (denyWrite()) return;
    const allList = (cachedDbMatches && cachedDbMatches.length) ? cachedDbMatches : Store.get('admin_matches', []);
    const target = allList.find(x => String(x.id) === String(id));
    if (!target) return;
    if (!confirm(`Permanently delete ${target.home} vs ${target.away} from database? This removes it from the database and user page.`)) return;
    let matches = Store.get('admin_matches', []).filter(m => String(m.id) !== String(id));
    Store.set('admin_matches', matches);
    if (cachedDbMatches && cachedDbMatches.length) {
      cachedDbMatches = cachedDbMatches.filter(m => String(m.id) !== String(id));
    }
    selectedSchedMatchIds.delete(String(id));
    fetch('../api/matches.php?action=delete_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ match_id: id })
    }).then(r => r.json()).then(res => {
      if (res.ok) {
        showToast(`Match ${target.home} vs ${target.away} deleted from database.`, 'info');
      }
    }).catch(()=>{});
    renderScheduleView();
    renderLiveMatchesView();
    updateNavBadges();
  }

  async function deleteSelectedScheduleMatches() {
    if (denyWrite()) return;
    const ids = Array.from(selectedSchedMatchIds);
    if (!ids.length) {
      showToast('Select at least one scheduled match first.', 'warning');
      return;
    }
    if (!confirm(`Delete ${ids.length} selected scheduled match(es) from the database?`)) return;

    const idSet = new Set(ids.map(String));
    let matches = Store.get('admin_matches', []).filter(m => !idSet.has(String(m.id)));
    Store.set('admin_matches', matches);
    if (cachedDbMatches && cachedDbMatches.length) {
      cachedDbMatches = cachedDbMatches.filter(m => !idSet.has(String(m.id)));
    }
    selectedSchedMatchIds.clear();
    renderScheduleView();
    updateNavBadges();

    try {
      const res = await fetch('../api/matches.php?action=bulk_delete_matches', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ match_ids: ids })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || `Deleted ${ids.length} scheduled matches.`, 'success');
      }
    } catch (e) {
      showToast('Failed to sync bulk deletion with server.', 'error');
    }
  }

  async function removeAllScheduledMatches() {
    if (denyWrite()) return;
    const filterDesc = (schedSourceFilter !== 'all' || schedSportFilter !== 'all')
      ? `all scheduled ${schedSourceFilter !== 'all' ? schedSourceFilter.toUpperCase() + ' ' : ''}${schedSportFilter !== 'all' ? getSportMeta(schedSportFilter).name + ' ' : ''}matches`
      : 'ALL scheduled matches';
    if (!confirm(`Are you sure you want to remove ${filterDesc} from the schedule and database?`)) return;

    const shouldRemove = m => {
      if (!isMatchUpcoming(m)) return false;
      if (schedSourceFilter === 'manual' && m.type !== 'manual') return false;
      if (schedSourceFilter === 'api' && m.type !== 'api') return false;
      if (schedSportFilter !== 'all' && m.sport !== schedSportFilter) return false;
      return true;
    };

    let matches = Store.get('admin_matches', []).filter(m => !shouldRemove(m));
    Store.set('admin_matches', matches);
    if (cachedDbMatches && cachedDbMatches.length) {
      cachedDbMatches = cachedDbMatches.filter(m => !shouldRemove(m));
    }
    selectedSchedMatchIds.clear();
    renderScheduleView();
    updateNavBadges();

    try {
      const res = await fetch('../api/matches.php?action=bulk_delete_matches', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          delete_all: true,
          source: schedSourceFilter,
          sport: schedSportFilter
        })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || 'Removed all scheduled matches.', 'success');
      }
    } catch (e) {
      showToast('Failed to remove scheduled matches from database.', 'error');
    }
  }

  // ----- Director Mode: set goals outcome and time of each goal -----
  let directorEditId = null;
  let dirRows = [];
  let dirLocked = false;

  function openDirectorForMatch(id) {
    const m = Store.get('admin_matches', []).find(x => String(x.id) === String(id));
    if (!m) return;
    directorEditId = id;
    dirLocked = (m.status === 'finished');
    dirRows = ((m.director && m.director.goalsStaged) || []).map(g => ({ minute: parseInt(g.minute, 10) || 1, team: g.team || 'home', triggered: !!g.triggered }));

    const kd = new Date(m.kickoffTs || (m.kickoff ? String(m.kickoff).trim().replace(' ', 'T') + (String(m.kickoff).includes('Z') ? '' : 'Z') : Date.now()));
    const kDate = kd.toLocaleDateString('en-GB', { timeZone: 'Africa/Accra', weekday: 'short', day: '2-digit', month: 'short' });
    const kTime = kd.toLocaleTimeString('en-GB', { timeZone: 'Africa/Accra', hour: '2-digit', minute: '2-digit', hour12: false });

    document.getElementById('dirMatchTitle').textContent = `${m.home} vs ${m.away}`;
    document.getElementById('dirMatchMeta').textContent = `${m.league} &middot; Kick-off ${kTime} GMT (${kDate}) &middot; ${m.duration_minutes || 90} mins`;
    document.getElementById('dirLockedNote').style.display = dirLocked ? 'block' : 'none';
    document.getElementById('dirSaveBtn').style.display = (dirLocked || isSubadmin) ? 'none' : '';
    const addBtn = document.getElementById('dirAddGoalBtn');
    if (addBtn) addBtn.style.display = dirLocked ? 'none' : '';

    renderDirectorRows();
    openModal('modalDirector');
  }

  function dirAddGoal() {
    if (dirLocked) return;
    const m = Store.get('admin_matches', []).find(x => String(x.id) === String(directorEditId));
    const last = dirRows.length ? dirRows[dirRows.length - 1].minute : 10;
    const nextMin = Math.min(88, last + 18);
    dirRows.push({ minute: nextMin, team: dirRows.length % 2 === 0 ? 'home' : 'away', triggered: false });
    renderDirectorRows();
  }

  function dirRemoveGoal(i) {
    if (dirLocked) return;
    dirRows.splice(i, 1);
    renderDirectorRows();
  }

  function dirApplyPreset(type) {
    if (dirLocked) return;
    switch(type) {
      case 'home_2_1':
        dirRows = [
          { minute: 23, team: 'home', triggered: false },
          { minute: 54, team: 'away', triggered: false },
          { minute: 78, team: 'home', triggered: false }
        ];
        break;
      case 'draw_1_1':
        dirRows = [
          { minute: 31, team: 'home', triggered: false },
          { minute: 67, team: 'away', triggered: false }
        ];
        break;
      case 'away_0_1':
        dirRows = [
          { minute: 62, team: 'away', triggered: false }
        ];
        break;
      case 'home_3_1':
        dirRows = [
          { minute: 14, team: 'home', triggered: false },
          { minute: 41, team: 'home', triggered: false },
          { minute: 65, team: 'away', triggered: false },
          { minute: 84, team: 'home', triggered: false }
        ];
        break;
      case 'draw_0_0':
      default:
        dirRows = [];
        break;
    }
    renderDirectorRows();
  }

  function dirSetMinute(i, v) { if (dirRows[i]) { dirRows[i].minute = parseInt(v, 10) || 0; updateDirectorPreview(); } }
  function dirSetTeam(i, v) { if (dirRows[i]) { dirRows[i].team = v; updateDirectorPreview(); } }

  function renderDirectorRows() {
    const m = Store.get('admin_matches', []).find(x => String(x.id) === String(directorEditId));
    const box = document.getElementById('dirGoalRows');
    if (!m || !box) return;
    if (!dirRows.length) {
      box.innerHTML = `<div style="font-size:11px;color:var(--text-dim);padding:14px;background:var(--bg-body);border-radius:var(--radius-sm);border:1px dashed var(--border);text-align:center;">
        <i class="fa-solid fa-futbol" style="margin-bottom:6px;display:block;color:var(--text-muted);"></i>No goals staged &mdash; target outcome is <b>0 - 0 (Draw)</b>.<br>Click "Add Goal Timing" or select a Quick Preset above.
      </div>`;
    } else {
      box.innerHTML = dirRows.map((g, i) => `
        <div class="dir-row">
          <span class="dir-n"><i class="fa-solid fa-futbol"></i> #${i + 1}</span>
          <label>Time (Min)
            <input type="number" min="1" max="90" class="form-input" style="font-weight:700;" value="${g.minute}" ${dirLocked ? 'disabled' : ''} oninput="AdminApp.dirSetMinute(${i}, this.value)">
          </label>
          <label>Scoring Team
            <select class="form-input" ${dirLocked ? 'disabled' : ''} onchange="AdminApp.dirSetTeam(${i}, this.value)">
              <option value="home" ${g.team === 'home' ? 'selected' : ''}>${esc(m.home)} (Home)</option>
              <option value="away" ${g.team === 'away' ? 'selected' : ''}>${esc(m.away)} (Away)</option>
            </select>
          </label>
          <div>
            ${!dirLocked ? `<button type="button" class="action-btn decline" onclick="AdminApp.dirRemoveGoal(${i})" title="Remove goal"><i class="fa-solid fa-trash-can"></i></button>` : ''}
          </div>
        </div>`).join('');
    }
    updateDirectorPreview();
  }

  function updateDirectorPreview() {
    const m = Store.get('admin_matches', []).find(x => String(x.id) === String(directorEditId));
    if (!m) return;
    const home = dirRows.filter(g => g.team === 'home').length;
    const away = dirRows.filter(g => g.team === 'away').length;
    const label = home > away ? 'Home Win' : (away > home ? 'Away Win' : 'Draw');
    const badgeColor = home > away ? 'var(--primary-hover)' : (away > home ? '#f87171' : '#fbbf24');
    const el = document.getElementById('dirPreview');
    const timeList = dirRows.map(g => `${g.minute}' (${g.team === 'home' ? esc(m.home.substring(0,3)) : esc(m.away.substring(0,3))})`).join(', ');

    if (el) {
      el.innerHTML = `
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
          <div>
            <span style="font-size:9.5px;text-transform:uppercase;color:var(--text-dim);font-weight:700;">Target Goals Outcome</span>
            <div style="font-size:15px;color:#fff;font-weight:800;margin-top:2px;">
              ${esc(m.home)} <span style="color:${badgeColor};font-size:18px;">${home} - ${away}</span> ${esc(m.away)}
              <span class="badge" style="background:rgba(255,255,255,0.08);color:#fff;margin-left:6px;font-size:9.5px;">${label}</span>
            </div>
          </div>
          <div style="text-align:right;">
            <span style="font-size:9.5px;text-transform:uppercase;color:var(--text-dim);font-weight:700;">Total Goals</span>
            <div class="num" style="font-size:16px;color:#fff;font-weight:700;">${dirRows.length} Goal${dirRows.length === 1 ? '' : 's'}</div>
          </div>
        </div>
        ${timeList ? `<div style="font-size:10px;color:var(--text-muted);margin-top:8px;border-top:1px dashed var(--border);padding-top:6px;"><i class="fa-solid fa-clock"></i> <b>Timeline:</b> ${timeList}</div>` : ''}
        <div style="font-size:9.5px;color:var(--text-dim);margin-top:4px;"><i class="fa-solid fa-bolt"></i> When the live match clock hits each minute, the goal automatically fires in the database and updates user screens!</div>
      `;
    }
  }

  function saveDirectorMode() {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => String(x.id) === String(directorEditId));
    if (!m) return;
    if (m.status === 'finished') { showToast('Match already finished — goals can no longer be changed.', 'error'); return; }

    for (let i = 0; i < dirRows.length; i++) {
      const mn = dirRows[i].minute;
      if (!Number.isInteger(mn) || mn < 1 || mn > (m.duration_minutes || 90)) {
        showToast(`Goal #${i + 1}: minute must be a whole number between 1 and ${m.duration_minutes || 90}.`, 'error');
        return;
      }
    }

    const goals = dirRows.map(g => ({ minute: g.minute, team: g.team, triggered: !!g.triggered })).sort((a, b) => a.minute - b.minute);
    const homeCount = goals.filter(g => g.team === 'home').length;
    const awayCount = goals.filter(g => g.team === 'away').length;
    const outcome = homeCount > awayCount ? 'home' : (awayCount > homeCount ? 'away' : 'draw');

    m.director = m.director || { matchDuration: m.duration_minutes || 90 };
    m.director.goalsStaged = goals;
    m.director.totalGoals = goals.length;
    m.director.preset = true;
    m.director.outcome = outcome;
    m.director.targetHome = homeCount;
    m.director.targetAway = awayCount;
    Store.set('admin_matches', matches);

    // Persist to MySQL database
    fetch('../api/matches.php?action=save_director_plan', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({
        match_id: directorEditId,
        goals: goals,
        target_home: homeCount,
        target_away: awayCount
      })
    }).then(r => r.json()).then(res => {
      if (res.ok) {
        showToast(`Director plan saved in database for ${m.home} vs ${m.away}: ${homeCount} - ${awayCount}`, 'success');
      }
    }).catch(()=>{});

    closeModal('modalDirector');
    const out = presetOutcome(m);
    showToast(`Director set for ${m.home} vs ${m.away}: ${out.home} - ${out.away} (${out.label})`, 'success');
    renderScheduleView();
    renderLiveMatchesView();
    if (currentView === 'director') renderDirectorView();
  }

  // ----- Edit kick-off date & time -----
  let editingKickoffId = null;
  function openEditKickoffModal(id) {
    if (denyWrite()) return;
    const m = Store.get('admin_matches', []).find(x => x.id === id);
    if (!m) return;
    if (m.status !== 'scheduled') { showToast('Kick-off can only be changed before the match starts.', 'error'); return; }
    editingKickoffId = id;
    document.getElementById('kickMatchTitle').textContent = `${m.home} vs ${m.away}`;
    document.getElementById('kickInput').value = toLocalInput(m.kickoffTs);
    const durEl = document.getElementById('kickDurationInput');
    if (durEl) durEl.value = m.duration_minutes || (m.director ? m.director.matchDuration : 90) || 90;
    openModal('modalEditKickoff');
  }

  function saveEditKickoff() {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === editingKickoffId);
    if (!m) return;
    const ts = new Date(document.getElementById('kickInput').value).getTime();
    if (isNaN(ts)) { showToast('Pick a valid date and time.', 'error'); return; }
    const durRaw = parseInt(document.getElementById('kickDurationInput')?.value || 90);
    const duration = isNaN(durRaw) || durRaw < 90 ? 90 : durRaw;

    m.kickoffTs = ts;
    m.kickoff = fmtKick(ts);
    m.duration_minutes = duration;
    if (m.director) m.director.matchDuration = duration;
    Store.set('admin_matches', matches);

    // Sync to database
    fetch('../api/matches.php?action=update_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({
        match_id: m.db_id || m.id,
        kickoff_at: new Date(ts).toISOString().slice(0, 19).replace('T', ' '),
        duration_minutes: duration
      })
    }).catch(()=>{});

    closeModal('modalEditKickoff');
    showToast(`Kick-off for ${m.home} vs ${m.away} set to ${m.kickoff} (${duration} mins)`, 'success');
    renderScheduleView();
  }

  // ----- Edit 1X2 odds (other markets are recalculated from them) -----
  let editingOddsId = null;
  function openEditOddsModal(id) {
    if (denyWrite()) return;
    const m = Store.get('admin_matches', []).find(x => x.id === id);
    if (!m) return;
    editingOddsId = id;
    const o = m.odds || {};
    document.getElementById('eoMatchTitle').textContent = `${m.home} vs ${m.away}`;
    document.getElementById('eoHome').value = Number(o.home || 2).toFixed(2);
    document.getElementById('eoDraw').value = Number(o.draw || 3.2).toFixed(2);
    document.getElementById('eoAway').value = Number(o.away || 3.5).toFixed(2);
    previewEditOdds();
    openModal('modalEditOdds');
  }

  function previewEditOdds() {
    const calc = calculateMarketsFrom1X2(document.getElementById('eoHome').value, document.getElementById('eoDraw').value, document.getElementById('eoAway').value);
    document.getElementById('eoCalc').innerHTML =
      `Auto markets: Over 2.5 <b>${calc.over25}</b> &middot; Under 2.5 <b>${calc.under25}</b> &middot; BTTS Yes <b>${calc.bttsYes}</b> &middot; BTTS No <b>${calc.bttsNo}</b>`;
  }

  function saveEditOdds() {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === editingOddsId);
    if (!m) return;
    const hOdd = parseFloat(document.getElementById('eoHome').value);
    const dOdd = parseFloat(document.getElementById('eoDraw').value);
    const aOdd = parseFloat(document.getElementById('eoAway').value);
    if ([hOdd, dOdd, aOdd].some(v => !(v >= 1.01))) {
      showToast('Each odd must be 1.01 or higher.', 'error');
      return;
    }
    m.odds = Object.assign(m.odds || {}, { home: hOdd, draw: dOdd, away: aOdd }, calculateMarketsFrom1X2(hOdd, dOdd, aOdd));
    Store.set('admin_matches', matches);
    fetch('../api/matches.php?action=update_odds', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ match_id: editingOddsId, odds_home: hOdd, odds_draw: dOdd, odds_away: aOdd })
    }).catch(()=>{});
    closeModal('modalEditOdds');
    showToast(`Odds updated for ${m.home} vs ${m.away}: 1 ${hOdd.toFixed(2)} · X ${dOdd.toFixed(2)} · 2 ${aOdd.toFixed(2)}`, 'success');
    renderScheduleView();
    if (currentView === 'odds') renderOddsView();
  }

  // Director Goal Timings
  let stagingMatchId = null;
  function openAddGoalStageModal(matchId) {
    stagingMatchId = matchId;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === matchId);
    if (!m) return;

    document.getElementById('goalStageMinute').value = 45;
    const sel = document.getElementById('goalStageTeamSelect');
    sel.innerHTML = `
      <option value="home">${esc(m.home)} (Home)</option>
      <option value="away">${esc(m.away)} (Away)</option>
    `;

    openModal('modalStageGoal');
  }

  function saveStagedGoal() {
    if (denyWrite()) return;
    if (!stagingMatchId) return;
    const minute = parseInt(document.getElementById('goalStageMinute').value) || 1;
    const team = document.getElementById('goalStageTeamSelect').value;

    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === stagingMatchId);
    if (!m) return;

    m.director = m.director || { matchDuration: 90, totalGoals: 0, goalsStaged: [] };
    m.director.goalsStaged = m.director.goalsStaged || [];

    m.director.goalsStaged.push({ minute, team, triggered: false });
    m.director.goalsStaged.sort((a, b) => a.minute - b.minute);
    m.director.totalGoals = m.director.goalsStaged.length;

    Store.set('admin_matches', matches);
    closeModal('modalStageGoal');
    showToast(`Goal staged at ${minute}' for ${team === 'home' ? m.home : m.away}!`, 'success');
    renderDirectorView();
  }

  function removeStagedGoal(matchId, idx) {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === matchId);
    if (!m || !m.director || !m.director.goalsStaged) return;

    m.director.goalsStaged.splice(idx, 1);
    m.director.totalGoals = m.director.goalsStaged.length;
    Store.set('admin_matches', matches);
    renderDirectorView();
  }

  // Odds editing
  function onOdds1X2Changed() {
    const inH = parseFloat(document.getElementById('oddsInput1').value) || 2.0;
    const inD = parseFloat(document.getElementById('oddsInputX').value) || 3.2;
    const inA = parseFloat(document.getElementById('oddsInput2').value) || 3.5;

    const calc = calculateMarketsFrom1X2(inH, inD, inA);

    document.getElementById('calcOver25').textContent = calc.over25;
    document.getElementById('calcUnder25').textContent = calc.under25;
    document.getElementById('calcBttsYes').textContent = calc.bttsYes;
    document.getElementById('calcBttsNo').textContent = calc.bttsNo;
    document.getElementById('calcHandicap').textContent = calc.handicap;

    // Save to match
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === selectedOddsMatchId);
    if (m) {
      m.odds = m.odds || {};
      m.odds.home = inH;
      m.odds.draw = inD;
      m.odds.away = inA;
      Object.assign(m.odds, calc);
      Store.set('admin_matches', matches);
    }
  }

  function toggleOddsLock() {
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => x.id === selectedOddsMatchId);
    if (!m) return;
    m.odds = m.odds || {};
    m.odds.locked = !m.odds.locked;
    Store.set('admin_matches', matches);
    showToast(`Odds for match are now ${m.odds.locked ? 'LOCKED' : 'UNLOCKED'}`, 'info');
    renderOddsView();
  }

  // Live match quick controls
  function quickAddGoal(id, team) {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => String(x.id) === String(id));
    if (!m) return;

    if (team === 'home') m.homeScore = (m.homeScore || 0) + 1;
    else m.awayScore = (m.awayScore || 0) + 1;

    // Track goal timing in director staged goals so manual goals have an exact minute recorded
    m.director = m.director || { matchDuration: m.duration_minutes || 90, goalsStaged: [] };
    m.director.goalsStaged = m.director.goalsStaged || [];
    const goalMin = m.clock || 1;
    m.director.goalsStaged.push({ minute: goalMin, team: team, triggered: true });
    m.director.totalGoals = m.director.goalsStaged.length;
    m.director.targetHome = m.homeScore;
    m.director.targetAway = m.awayScore;

    Store.set('admin_matches', matches);
    fetch('../api/matches.php?action=update_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({
        match_id: id,
        score_home: m.homeScore,
        score_away: m.awayScore,
        clock: m.clock,
        director_plan: {
          goals: m.director.goalsStaged,
          target_home: m.homeScore,
          target_away: m.awayScore,
          outcome: m.homeScore > m.awayScore ? 'home' : (m.awayScore > m.homeScore ? 'away' : 'draw'),
          total_goals: m.director.goalsStaged.length
        }
      })
    }).catch(()=>{});
    showToast(`Goal recorded at ${goalMin}' for ${team === 'home' ? m.home : m.away}! (${m.homeScore} - ${m.awayScore})`, 'success');
    renderLiveMatchesView();
    if (currentView === 'director') renderDirectorView();
  }

  function quickEndMatch(id) {
    if (denyWrite()) return;
    const matches = Store.get('admin_matches', []);
    const m = matches.find(x => String(x.id) === String(id));
    if (!m) return;
    if (!confirm(`End match ${m.home} vs ${m.away} as Full Time (FT)?`)) return;

    m.status = 'finished';
    m.clockRunning = false;
    Store.set('admin_matches', matches);
    fetch('../api/matches.php?action=update_match', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ match_id: m.db_id || id, status: 'finished', clock: m.duration_minutes || 90 })
    }).then(r => r.json()).then(res => {
      if (res.ok) {
        showToast(`Match ended: ${m.home} ${m.homeScore} - ${m.awayScore} ${m.away} (Full Time)`, 'info');
      }
    }).catch(()=>{});
    renderLiveMatchesView();
    renderScheduleView();
    updateNavBadges();
  }

  // Payment Gateway Service Activation & Switching
  async function toggleGatewayActiveService(gatewayId) {
    if (denyWrite()) return;
    try {
      const res = await fetch('../api/gateways.php?action=toggle_active', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: gatewayId })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || 'Payment gateway status updated in database!', 'success');
        await renderGatewaysView();
      } else {
        showToast((data && data.msg) || 'Failed to update gateway status', 'danger');
      }
    } catch (e) {
      console.error('Failed to toggle gateway:', e);
      showToast('Error updating gateway in database', 'danger');
    }
  }

  async function switchActivePaymentMethod(slug) {
    if (denyWrite()) return;
    try {
      const res = await fetch('../api/gateways.php?action=activate_slug', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ slug })
      });
      const data = await res.json();
      if (data && data.ok) {
        showToast(data.msg || 'Payment method switched!', 'success');
        await renderGatewaysView();
      } else {
        showToast((data && data.msg) || 'Failed to switch payment method', 'danger');
      }
    } catch (e) {
      console.error('Failed to switch payment method:', e);
      showToast('Network error switching payment method', 'danger');
    }
  }

  function onGatewayTypeChanged() {
    const sel = document.getElementById('gwConfigType');
    const slugEl = document.getElementById('gwConfigSlug');
    if (!sel) return;
    const isLink = (sel.value === 'payment_link');
    const isManual = (slugEl && slugEl.value === 'manual-momo');
    const pGroup = document.getElementById('gwGroupPaymentUrl');
    const aGroup = document.getElementById('gwGroupApiFields');
    const mGroup = document.getElementById('gwGroupManualMomo');
    if (pGroup) pGroup.style.display = (isLink || isManual || sel.value === 'mobile_money') ? 'block' : 'none';
    if (aGroup) aGroup.style.display = (!isLink && !isManual) ? 'block' : 'none';
    if (mGroup) mGroup.style.display = isManual ? 'block' : 'none';
  }

  let editingGatewayId = null;
  function openGatewayConfigModal(id) {
    if (denyWrite()) return;
    editingGatewayId = id;
    const isNew = (!id || id === 'new');
    let g = null;
    if (!isNew) {
      g = adminGatewaysCache.find(x => String(x.id) === String(id)) ||
          (Store.get('admin_gateways', [])).find(x => String(x.id) === String(id));
    }

    const idEl = document.getElementById('gwConfigId');
    const slugEl = document.getElementById('gwConfigSlug');
    const nameEl = document.getElementById('gwConfigNameInput');
    const typeEl = document.getElementById('gwConfigType');
    const minEl = document.getElementById('gwConfigMinDep');
    const maxEl = document.getElementById('gwConfigMaxDep');
    const urlEl = document.getElementById('gwConfigPaymentUrl');
    const instEl = document.getElementById('gwConfigInstructions');
    const apiEl = document.getElementById('gwConfigApiKey');
    const secEl = document.getElementById('gwConfigSecretKey');
    const hookEl = document.getElementById('gwConfigWebhookUrl');
    const feeEl = document.getElementById('gwConfigFee');
    const actEl = document.getElementById('gwConfigIsActive');

    const cfg = (g && g.config) ? g.config : {};
    const nets = cfg.networks || {};
    const mtn = nets.mtn || {};
    const telecel = nets.telecel || {};

    if (idEl) idEl.value = isNew ? '' : (g ? g.id : '');
    if (slugEl) slugEl.value = isNew ? '' : (g ? (g.slug || '') : '');
    if (nameEl) nameEl.value = g ? (g.name || '') : '';
    if (typeEl) typeEl.value = g ? (g.type || 'payment_link') : 'payment_link';
    if (minEl) minEl.value = g && g.min_deposit !== undefined ? g.min_deposit : 10;
    if (maxEl) maxEl.value = g && g.max_deposit !== undefined ? g.max_deposit : 50000;
    if (urlEl) urlEl.value = g ? (g.payment_url || g.paymentUrl || '') : '';
    if (instEl) instEl.value = g ? (g.instructions || '') : '';
    if (apiEl) apiEl.value = g ? (cfg.apiKey || g.api_key || g.apiKey || '') : '';
    if (secEl) secEl.value = g ? (cfg.secretKey || g.secret_key || g.secretKey || '') : '';
    if (hookEl) hookEl.value = g ? (cfg.webhookUrl || g.webhook_url || g.webhookUrl || '') : '';
    if (feeEl) feeEl.value = g ? (g.fee_pct !== undefined ? g.fee_pct : (g.feePct || 0)) : 0;
    if (actEl) actEl.checked = g ? (!!g.is_active || !!g.isActive) : false;

    const mtnEn = document.getElementById('gwMtnEnabled');
    const mtnNum = document.getElementById('gwMtnNumber');
    const mtnName = document.getElementById('gwMtnName');
    const mtnUssd = document.getElementById('gwMtnUssd');
    if (mtnEn) mtnEn.checked = mtn.enabled !== false;
    if (mtnNum) mtnNum.value = mtn.receiving_number || '024 000 9900';
    if (mtnName) mtnName.value = mtn.account_name || 'ROVIXO GAMING LTD';
    if (mtnUssd) mtnUssd.value = mtn.ussd_code || '*170#';

    const telEn = document.getElementById('gwTelecelEnabled');
    const telNum = document.getElementById('gwTelecelNumber');
    const telName = document.getElementById('gwTelecelName');
    const telUssd = document.getElementById('gwTelecelUssd');
    if (telEn) telEn.checked = telecel.enabled !== false;
    if (telNum) telNum.value = telecel.receiving_number || '020 000 8800';
    if (telName) telName.value = telecel.account_name || 'ROVIXO GAMING LTD';
    if (telUssd) telUssd.value = telecel.ussd_code || '*110#';

    onGatewayTypeChanged();
    openModal('modalGatewayConfig');
  }

  async function saveGatewayConfig() {
    if (denyWrite()) return;
    const id = document.getElementById('gwConfigId')?.value || null;
    const slug = document.getElementById('gwConfigSlug')?.value || '';
    const name = document.getElementById('gwConfigNameInput')?.value.trim();
    if (!name) {
      showToast('Please enter a gateway/rail name', 'warning');
      return;
    }
    const type = document.getElementById('gwConfigType')?.value || 'payment_link';
    const minDeposit = parseFloat(document.getElementById('gwConfigMinDep')?.value) || 10;
    const maxDeposit = parseFloat(document.getElementById('gwConfigMaxDep')?.value) || 50000;
    const paymentUrl = document.getElementById('gwConfigPaymentUrl')?.value.trim() || '';
    const instructions = document.getElementById('gwConfigInstructions')?.value.trim() || '';
    const apiKey = document.getElementById('gwConfigApiKey')?.value.trim() || '';
    const secretKey = document.getElementById('gwConfigSecretKey')?.value.trim() || '';
    const webhookUrl = document.getElementById('gwConfigWebhookUrl')?.value.trim() || '';
    const feePct = parseFloat(document.getElementById('gwConfigFee')?.value) || 0;
    const isActive = document.getElementById('gwConfigIsActive')?.checked ? 1 : 0;

    const payload = {
      id: id || null,
      slug: slug,
      name: name,
      type: type,
      min_deposit: minDeposit,
      max_deposit: maxDeposit,
      payment_url: paymentUrl,
      instructions: instructions,
      api_key: apiKey,
      secret_key: secretKey,
      webhook_url: webhookUrl,
      fee_pct: feePct,
      is_active: isActive
    };

    if (slug === 'manual-momo') {
      const mtnUssd = document.getElementById('gwMtnUssd')?.value.trim() || '*170#';
      const telUssd = document.getElementById('gwTelecelUssd')?.value.trim() || '*110#';
      payload.config = {
        networks: {
          mtn: {
            enabled: !!document.getElementById('gwMtnEnabled')?.checked,
            name: 'MTN Mobile Money',
            short_name: 'MTN MoMo',
            receiving_number: document.getElementById('gwMtnNumber')?.value.trim() || '024 000 9900',
            account_name: document.getElementById('gwMtnName')?.value.trim() || 'ROVIXO GAMING LTD',
            ussd_code: mtnUssd,
            ussd_instructions: `Dial ${mtnUssd}, choose 1 (Transfer Money), choose 1 (MoMo User), enter the receiving number, enter your deposit amount, and confirm with your PIN.`
          },
          telecel: {
            enabled: !!document.getElementById('gwTelecelEnabled')?.checked,
            name: 'Telecel Cash',
            short_name: 'Telecel Cash',
            receiving_number: document.getElementById('gwTelecelNumber')?.value.trim() || '020 000 8800',
            account_name: document.getElementById('gwTelecelName')?.value.trim() || 'ROVIXO GAMING LTD',
            ussd_code: telUssd,
            ussd_instructions: `Dial ${telUssd}, choose 1 (Send Money), select Telecel Cash, enter the receiving number, enter your deposit amount, and confirm with your PIN.`
          }
        }
      };
    }

    try {
      const res = await fetch('../api/gateways.php?action=save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (data && data.ok) {
        closeModal('modalGatewayConfig');
        showToast(data.msg || `Gateway rail "${name}" saved to database`, 'success');
        await renderGatewaysView();
      } else {
        showToast((data && data.msg) || 'Failed to save gateway configuration', 'danger');
      }
    } catch (e) {
      console.error('Error saving gateway:', e);
      showToast('Network error saving gateway configuration', 'danger');
    }
  }

  function testGatewayRedirect(gatewayId, url) {
    if (!url) {
      showToast('No payment URL configured for this gateway', 'warning');
      return;
    }
    const a = document.createElement('a');
    a.href = url;
    a.target = '_blank';
    a.rel = 'noreferrer noopener';
    a.referrerPolicy = 'no-referrer';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    showToast('Opening payment link with Referrer: none', 'info');
  }

  // --- Modal Helpers ---
  function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('active');
  }

  function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('active');
  }

  // --- Authentication Session & Role Binding ---
  function logout() {
    Store.del('admin_auth');
    Store.del('active_role');
    showToast('Signed out of administrative control', 'info');
    setTimeout(() => {
      window.location.replace('login.php');
    }, 400);
  }

  function applyAuthSession(auth) {
    const avatarEl = document.getElementById('sidebarAvatar');
    const nameEl = document.getElementById('sidebarAdminName');
    const roleEl = document.getElementById('sidebarAdminRole');

    if (auth.role === 'subadmin') {
      isSubadmin = true;
      currentAuthSub = {
        id: auth.id || null,
        name: auth.name || 'Subadmin Partner',
        code: auth.code,
        color: auth.color || '#0284c7'
      };
      const sub = getSubadmin(auth.code) || currentAuthSub;

      activeRole = sub.code || auth.code;
      Filters.sub = activeRole;

      if (avatarEl) {
        avatarEl.textContent = (sub.name || 'SP').split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
        avatarEl.style.background = sub.color || '#0284c7';
        avatarEl.style.boxShadow = `0 0 14px ${hexToRgba(sub.color || '#0284c7', 0.45)}`;
      }
      if (nameEl) nameEl.textContent = sub.name;
      if (roleEl) roleEl.innerHTML = `<span style="color:${sub.color || '#38bdf8'};font-weight:700;">Partner &middot; ${sub.code}</span>`;

      // Brand logo text and title
      const brandLogoText = document.getElementById('brandLogoText');
      if (brandLogoText) {
        brandLogoText.innerHTML = `PRIME STAKE <span class="admin-badge" style="background:${hexToRgba(sub.color || '#2e47ff', 0.25)};color:#ffe600;border:1px solid ${sub.color || '#2e47ff'};font-size:10px;padding:2px 7px;border-radius:4px;">PARTNER</span>`;
      }
      const titleEl = document.getElementById('pageTitleText');
      if (titleEl) {
        titleEl.textContent = `Partner Portal · ${sub.name}`;
      }

      // Populate and reveal Partner Referral Link Card
      const refCard = document.getElementById('subadminReferralCard');
      const refInput = document.getElementById('subRefLinkInput');
      const refBadge = document.getElementById('subRefCodeBadge');
      const subCodeVal = sub.code || sub.agent_code || auth.code || '';
      const baseRoot = window.location.origin + window.location.pathname.replace(/\/admin\/.*$/i, '');
      const fullRefUrl = (sub.referral_link && /^https?:\/\//i.test(sub.referral_link))
        ? sub.referral_link
        : `${baseRoot}/signup.php?ref=${encodeURIComponent(subCodeVal)}`;
      if (refBadge) refBadge.textContent = subCodeVal;
      if (refInput) refInput.value = fullRefUrl;
      if (refCard) refCard.style.display = 'block';

      // Hide all links not in SUBADMIN_VIEWS
      document.querySelectorAll('.sidebar-nav .nav-link').forEach(el => {
        const v = el.getAttribute('data-view');
        if (!SUBADMIN_VIEWS.includes(v)) {
          el.style.display = 'none';
        } else {
          el.style.display = 'flex';
        }
      });
      // Hide all section titles
      document.querySelectorAll('.sidebar-nav .nav-section-title').forEach(t => {
        t.style.display = 'none';
      });
      // Hide superadmin-only dashboard bars and creation buttons
      document.querySelectorAll('.dash-subadmin-bar, #dashStatSubadmins, #topBellBtn, #dashScheduleBtn, #btnCreateUser').forEach(el => el.style.display = 'none');
      document.body.classList.add('role-subadmin');
    } else {
      // Super Administrator: sees the whole system
      isSubadmin = false;
      activeRole = 'admin';

      if (avatarEl) {
        avatarEl.textContent = 'AD';
        avatarEl.style.background = 'linear-gradient(135deg, #281ce8, #2e47ff)';
        avatarEl.style.boxShadow = '0 0 14px rgba(46, 71, 255, 0.4)';
      }
      const refCard = document.getElementById('subadminReferralCard');
      if (refCard) refCard.style.display = 'none';
      if (nameEl) nameEl.textContent = auth.name || 'Super Administrator';
      if (roleEl) roleEl.textContent = 'Root Authority';

      // Ensure all navigation items and sections are completely visible for superadmin
      document.querySelectorAll('.sidebar-nav .nav-link').forEach(el => {
        el.style.display = 'flex';
      });
      document.querySelectorAll('.sidebar-nav .nav-section-title').forEach(t => {
        t.style.display = 'block';
      });
      document.querySelectorAll('.dash-subadmin-bar, #dashStatSubadmins, #topBellBtn').forEach(el => {
        el.style.display = '';
      });
      document.body.classList.remove('role-subadmin');
    }
  }

  // --- Database Synchronization (Real-time Matches and Teams) ---
  function mapRawDbMatchesToAdmin(rawMatches) {
    return (rawMatches || []).map(m => {
      const o1 = (m.o && m.o[0]) ? m.o[0] : 2.00;
      const oX = (m.o && m.o[1]) ? m.o[1] : 3.20;
      const o2 = (m.o && m.o[2]) ? m.o[2] : (m.o && m.o[1] ? m.o[1] : 3.50);
      return {
        id: m.id,
        type: m.source || 'manual',
        sport: m.sport,
        league: m.league,
        home: m.home,
        away: m.away,
        home_logo: m.home_logo || null,
        away_logo: m.away_logo || null,
        homeScore: m.hs != null ? parseInt(m.hs) : 0,
        awayScore: m.as != null ? parseInt(m.as) : 0,
        status: (m.status || 'scheduled').toLowerCase(),
        clock: m.clock != null ? parseInt(m.clock) : 0,
        clockRunning: (m.status || '').toLowerCase() === 'live',
        kickoff: m.kickoff_at,
        kickoffTs: m.kickoff_ts || (m.kickoff_at ? new Date(String(m.kickoff_at).replace(' ', 'T') + 'Z').getTime() : Date.now()),
        duration_minutes: m.duration_minutes || 90,
        api_fixture_id: m.api_fixture_id || null,
        api_elapsed: m.api_elapsed != null ? parseInt(m.api_elapsed) : null,
        match_status: m.match_status || null,
        is_cashout_locked: !!(parseInt(m.is_cashout_locked) || 0),
        odds: {
          home: o1,
          draw: oX,
          away: o2,
          locked: !!(parseInt(m.is_odds_locked) || 0),
          ...calculateMarketsFrom1X2(o1, oX, o2)
        },
        director: m.director_plan ? {
          matchDuration: m.duration_minutes || 90,
          totalGoals: m.director_plan.total_goals || ((m.director_plan.goals || []).length),
          goalsStaged: m.director_plan.goals || [],
          preset: true,
          outcome: m.director_plan.outcome || m.result,
          targetHome: m.director_plan.target_home,
          targetAway: m.director_plan.target_away
        } : {
          matchDuration: m.duration_minutes || 90,
          totalGoals: (m.hs || 0) + (m.as || 0),
          goalsStaged: []
        }
      };
    });
  }

  async function fetchMatchesOnlyFromDb() {
    try {
      const res = await fetch('../api/matches.php?action=list&_t=' + Date.now(), { cache: 'no-store' });
      if (res.ok) {
        const mData = await res.json();
        if (mData && mData.ok && Array.isArray(mData.matches)) {
          const dbMatches = mapRawDbMatchesToAdmin(mData.matches);
          cachedDbMatches = dbMatches;
          hasFetchedScheduleFromServer = true;
          Store.set('admin_matches', dbMatches);
          return dbMatches;
        }
      }
    } catch (e) {
      console.warn('Error fetching matches directly from DB:', e);
    }
    return cachedDbMatches || [];
  }

  async function syncDbMatchesAndTeams() {
    try {
      const ts = Date.now();
      // Concurrently fetch real matches, teams, deposits, withdrawals, stats, users, subadmins, and bets
      const [tRes, mRes, dRes, wRes, sRes, uRes, subRes, bRes] = await Promise.allSettled([
        fetch('../api/matches.php?action=teams&_t=' + ts, { cache: 'no-store' }),
        fetch('../api/matches.php?action=list&_t=' + ts, { cache: 'no-store' }),
        fetch('../api/admin.php?action=all_deposits&_t=' + ts, { cache: 'no-store' }),
        fetch('../api/admin.php?action=withdrawals_queue&_t=' + ts, { cache: 'no-store' }),
        fetch('../api/admin.php?action=stats&_t=' + ts, { cache: 'no-store' }),
        fetch('../api/admin.php?action=users&_t=' + ts, { cache: 'no-store' }),
        fetch('../api/admin.php?action=subadmins&_t=' + ts, { cache: 'no-store' }),
        fetch('../api/admin.php?action=pending_bets&_t=' + ts, { cache: 'no-store' })
      ]);

      // 1. Process teams
      if (tRes.status === 'fulfilled' && tRes.value.ok) {
        try {
          const tData = await tRes.value.json();
          if (tData.ok && Array.isArray(tData.teams) && tData.teams.length) {
            const dbTeams = tData.teams.map(t => ({
              id: t.id,
              name: t.name,
              short: t.abbreviation,
              sport: t.sport || 'football',
              shape: 'shield',
              primaryColor: t.primary_color || '#0ab646',
              secondaryColor: t.text_color || '#ffffff',
              logo_url: t.logo_url || null,
              country: 'Ghana',
              league: 'Premier League',
              source: t.source || 'manual',
              createdAt: Date.now()
            }));
            cachedDbTeams = dbTeams;
            updateTeamsLogoMap(dbTeams);
            Store.set('admin_teams', dbTeams);
          }
        } catch (eTeam) { console.warn('Error parsing teams from DB:', eTeam); }
      }

      // 2. Process matches
      if (mRes.status === 'fulfilled' && mRes.value.ok) {
        try {
          const mData = await mRes.value.json();
          if (mData.ok && Array.isArray(mData.matches)) {
            const dbMatches = mapRawDbMatchesToAdmin(mData.matches);
            cachedDbMatches = dbMatches;
            hasFetchedScheduleFromServer = true;
            Store.set('admin_matches', dbMatches);
          }
        } catch (eMatch) { console.warn('Error parsing matches from DB:', eMatch); }
      }

      // 3. Process deposits
      if (dRes.status === 'fulfilled' && dRes.value.ok) {
        try {
          const dData = await dRes.value.json();
          if (dData.ok && Array.isArray(dData.deposits)) {
            const dbDeposits = dData.deposits.map(d => ({
              id: d.deposit_ref || ('DEP-' + d.id),
              numericId: d.id,
              userName: d.user_name,
              userEmail: d.user_email,
              userPhone: d.user_phone,
              amount: parseFloat(d.amount) || 0,
              bonusAmount: parseFloat(d.bonus_amount || 0),
              method: d.network || d.gateway_name || 'MTN MoMo',
              receivingNumber: d.receiving_number || '',
              ref: d.txn_reference || '',
              subadminRef: d.agent_code || d.subadmin_name || null,
              subadminName: d.subadmin_name || null,
              subadminColor: d.subadmin_color || null,
              status: d.status,
              createdAt: d.created_at ? (new Date(String(d.created_at).replace(' ', 'T'))).getTime() : Date.now(),
              resolvedAt: d.reviewed_at ? (new Date(String(d.reviewed_at).replace(' ', 'T'))).getTime() : null,
              declineReason: d.review_note || null
            }));
            Store.set('admin_deposits', dbDeposits);
          }
        } catch (eDep) { console.warn('Error parsing deposits from DB:', eDep); }
      }

      // 4. Process withdrawals
      if (wRes.status === 'fulfilled' && wRes.value.ok) {
        try {
          const wData = await wRes.value.json();
          if (wData.ok && Array.isArray(wData.withdrawals)) {
            const dbWithdrawals = wData.withdrawals.map(w => ({
              id: w.withdrawal_ref || ('WTH-' + w.id),
              numericId: w.id,
              userName: w.user_name,
              userEmail: w.user_email,
              userPhone: w.user_phone,
              amount: parseFloat(w.amount) || 0,
              fee: parseFloat(w.fee || 0),
              net: parseFloat(w.net_amount || w.amount) || 0,
              method: w.payout_rail || 'MTN Mobile Money',
              accountNumber: w.payout_account,
              accountName: w.payout_name || w.user_name,
              status: w.status,
              createdAt: w.created_at ? (new Date(String(w.created_at).replace(' ', 'T'))).getTime() : Date.now(),
              resolvedAt: w.reviewed_at ? (new Date(String(w.reviewed_at).replace(' ', 'T'))).getTime() : null,
              reviewNote: w.review_note || null,
              subadminRef: w.agent_code || w.subadmin_name || null,
              subadminName: w.subadmin_name || null,
              subadminColor: w.subadmin_color || null
            }));
            Store.set('admin_withdrawals', dbWithdrawals);
          }
        } catch (eWith) { console.warn('Error parsing withdrawals from DB:', eWith); }
      }

      // 5. Process live server stats
      if (sRes.status === 'fulfilled' && sRes.value.ok) {
        try {
          const sData = await sRes.value.json();
          if (sData && sData.ok && sData.stats) {
            cachedDashboardStats = sData.stats;
          }
        } catch (eStats) { console.warn('Error parsing stats from DB:', eStats); }
      }

      // 6. Process users
      if (uRes.status === 'fulfilled' && uRes.value.ok) {
        try {
          const uData = await uRes.value.json();
          if (uData && uData.ok && Array.isArray(uData.users)) {
            cachedDbUsers = uData.users.map(u => ({
              id: parseInt(u.id),
              name: u.name,
              email: u.email,
              phone: u.phone || '',
              balance: parseFloat(u.balance) || 0,
              bonus_balance: parseFloat(u.bonus_balance) || 0,
              vip: !!parseInt(u.vip),
              status: u.status || 'active',
              joined: u.joined_at ? (new Date(String(u.joined_at).replace(' ', 'T'))).getTime() : Date.now(),
              subadminRef: u.agent_code || (u.referred_by ? String(u.referred_by) : null),
              subadminName: u.subadmin_name,
              subadminCode: u.agent_code,
              subadminColor: u.subadmin_color,
              referral_code_used: u.referral_code_used || '',
              avatar_initials: u.avatar_initials || '',
              kyc_step: parseInt(u.kyc_step, 10) || 0,
              kyc_status: u.kyc_status || 'unverified',
              kyc_notes: u.kyc_notes || '',
              kyc_submitted_at: u.kyc_submitted_at || null
            }));
            const uMap = {};
            cachedDbUsers.forEach(u => { uMap[u.email] = u; });
            Store.set('users', uMap);
          }
        } catch (eUsers) { console.warn('Error parsing users from DB:', eUsers); }
      }

      // 7. Process subadmins
      if (subRes.status === 'fulfilled' && subRes.value.ok) {
        try {
          const subData = await subRes.value.json();
          if (subData && subData.ok && Array.isArray(subData.subadmins)) {
            const dbSubadmins = subData.subadmins.map(s => ({
              id: s.id,
              name: s.name,
              email: s.email,
              phone: s.phone,
              code: s.agent_code,
              color: s.color_hex || '#0284c7',
              commissionPct: parseFloat(s.commission_pct || 15),
              status: s.status || 'active',
              referralLink: s.referral_link,
              totalMembers: parseInt(s.total_members || 0)
            }));
            Store.set('admin_subadmins', dbSubadmins);
          }
        } catch (eSub) { console.warn('Error parsing subadmins from DB:', eSub); }
      }

      // 8. Process bets
      if (bRes.status === 'fulfilled' && bRes.value.ok) {
        try {
          const bData = await bRes.value.json();
          if (bData && bData.ok && Array.isArray(bData.bets)) {
            const dbBets = bData.bets.map(b => ({
              id: b.slip_ref || ('BET-' + b.id),
              numericId: b.id,
              userName: b.user_name,
              userEmail: b.user_email,
              stake: parseFloat(b.stake) || 0,
              odds: parseFloat(b.total_odds) || 0,
              returnAmt: parseFloat(b.potential_return) || 0,
              status: b.status,
              placedAt: b.created_at ? (new Date(String(b.created_at).replace(' ', 'T'))).getTime() : Date.now(),
              legs: b.legs || []
            }));
            Store.set('admin_bets', dbBets);
          }
        } catch (eBets) { console.warn('Error parsing bets from DB:', eBets); }
      }
    } catch(e) {
      console.warn('DB sync warning:', e);
    }
  }

  // --- Initialization ---
  async function init() {
    // 0. Enforce Authentication
    const auth = Store.get('admin_auth', null);
    if (!auth || !auth.role) {
      window.location.replace('login.php');
      return;
    }

    // Purge any lingering legacy mock matches or stale finished-only snapshots from localStorage
    try {
      const stored = localStorage.getItem('bs_admin_matches');
      if (stored) {
        if (stored.includes('M-MAN-') || stored.includes('M-API-') || !stored.includes('"scheduled"')) {
          localStorage.removeItem('bs_admin_matches');
        }
      }
    } catch (e) {}

    // 1. Immediately bind authenticated identity & UI event listeners
    try {
      applyAuthSession(auth);
    } catch (e) {
      console.error('Auth session bind error:', e);
    }

    // Setup hash listener for router
    window.addEventListener('hashchange', () => {
      const h = (window.location.hash || '').replace(/^#/, '');
      if (h && h !== currentView) {
        navigateTo(h);
      }
    });

    // Global click listener for SPA navigation across links and buttons
    document.addEventListener('click', (e) => {
      const link = e.target.closest('.sidebar-nav .nav-link, a[data-view], button[data-view]');
      if (link) {
        const v = link.getAttribute('data-view') || (link.getAttribute('href') || '').replace(/^#/, '');
        if (v && v !== '#') {
          e.preventDefault();
          navigateTo(v, e);
        }
      }
    });

    // Setup sidebar toggle for mobile
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        document.getElementById('sidebar')?.classList.toggle('open');
      });
    }

    const statusSel = document.getElementById('depositHistoryStatusFilter');
    if (statusSel) {
      statusSel.addEventListener('change', e => {
        depositFilterStatus = e.target.value;
        renderDepositHistoryView();
      });
    }

    // Odds Match Selector
    const oddsSel = document.getElementById('oddsMatchSelect');
    if (oddsSel) {
      oddsSel.addEventListener('change', e => {
        selectedOddsMatchId = e.target.value;
        renderOddsView();
      });
    }

    // Start Real-time Game Clock & Traffic pulse engine
    try { startSimulationEngine(); } catch (e) {}
    try { startGuardEngine(); } catch (e) {}

    // Immediate initial navigation to current hash or dashboard
    const initialHash = (window.location.hash || '').replace(/^#/, '').trim() || 'dashboard';
    navigateTo(initialHash);

    // 2. Perform background data synchronization without blocking user navigation
    (async () => {
      try {
        await seedInitialData();
        await loadUsersFromDb();
        await syncDbMatchesAndTeams();
        migrateMatches();
        renderActiveView();
      } catch (err) {
        console.warn('Background data sync warning:', err);
      }
    })();
  }

  // Expose public API
  function copyMyReferralLink() {
    const inp = document.getElementById('subRefLinkInput');
    const url = inp ? inp.value.trim() : '';
    if (!url) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(() => showToast('Partner referral link copied!', 'success')).catch(() => {
        inp.select();
        document.execCommand('copy');
        showToast('Partner referral link copied!', 'success');
      });
    } else if (inp) {
      inp.select();
      document.execCommand('copy');
      showToast('Partner referral link copied!', 'success');
    }
  }

  function copyMyAgentCode() {
    const badge = document.getElementById('subRefCodeBadge');
    const code = badge ? badge.textContent.trim() : '';
    if (!code) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).then(() => showToast(`Agent code ${code} copied!`, 'success')).catch(() => {});
    } else {
      showToast(`Your agent code: ${code}`, 'info');
    }
  }

  return {
    init,
    copyMyReferralLink,
    copyMyAgentCode,
    logout,
    navigateTo,
    showToast,
    setDashboardChartDays,
    openCreateUserModal,
    generateNewUserPassword,
    saveCreateUser,
    loadUsersFromDb,
    renderUsersView,
    openEditUserFullModal,
    onEditFullBalActionChanged,
    saveEditUserFull,
    toggleUserBanDb,
    approveKycStage,
    rejectKycStage,
    openEditBalanceModal,
    saveEditBalance,
    openChangePasswordModal,
    saveChangePassword,
    toggleUserBan: toggleUserBanDb,
    renderDepositRequestView,
    refreshDepositsFromDb,
    approveDeposit,
    openDeclineDepositModal,
    confirmDeclineDeposit,
    approveWithdrawal,
    openDeclineWithdrawalModal,
    confirmDeclineWithdrawal,
    declineWithdrawal,
    settleBet,
    selectSupportTicket,
    sendSupportReply,
    toggleTicketStatus,
    openBlockIpModal,
    confirmBlockIp,
    toggleUnderAttack,
    resetGuardSessions,
    saveGuardConfig,
    banIp,
    clearThreatLogs,
    unblockIp,
    openCreateSubadminModal,
    saveNewSubadmin,
    openEditSubadminModal,
    saveEditSubadmin,
    deleteSubadmin,
    openAddTeamModal,
    previewEmblemUpload,
    openEditTeamModal,
    saveEditedTeam,
    updateTeamEmblemPreview,
    saveCustomTeam,
    deleteTeam,
    onTeamCheckChange,
    toggleSelectAllTeams,
    deleteSelectedTeams,
    autoScheduleManualMatches,
    scheduleTodaysManualMatches,
    pullApiSportsGames,
    scheduleTodaysApiMatches,
    filterScheduleSource,
    importSingleApiMatch,
    openCreateManualMatchModal,
    onManualMatchSportChanged,
    saveManualMatch,
    generate2DaySchedule,
    openDirectorForMatch,
    dirSetMinute,
    dirSetTeam,
    saveDirectorMode,
    openEditKickoffModal,
    saveEditKickoff,
    openEditOddsModal,
    previewEditOdds,
    saveEditOdds,
    startMatch,
    toggleMatchClock,
    stepMatchClock,
    resetMatchClock,
    deleteMatch,
    openAddGoalStageModal,
    saveStagedGoal,
    removeStagedGoal,
    onOdds1X2Changed,
    toggleOddsLock,
    quickAddGoal,
    quickEndMatch,
    toggleGatewayActiveService,
    switchActivePaymentMethod,
    openGatewayConfigModal,
    saveGatewayConfig,
    onGatewayTypeChanged,
    testGatewayRedirect,
    closeModal,
    renderUsersView,
    renderTeamsView,
    setTeamSportFilter,
    filterTeamTable,
    setSubFilter,
    setRangeFilter,
    setCustomRange,
    setApiViewFilter,
    filterApiTable,
    renderImportApiView,
    pullLiveApiGames,
    syncLiveApiScores,
    importSingleApiFixture,
    goToMatchSchedule,
    renderDepositRequestView,
    renderDepositHistoryView,
    setSchedSportFilter,
    filterScheduleTable,
    setLiveSportFilter,
    filterLiveTable,
    toggleLiveViewMode,
    dirAddGoal,
    dirRemoveGoal,
    dirApplyPreset,
    toggleOddsLockDb,
    toggleCashoutLockDb,
    openCreateManualMatchForTeam,
    scheduleMatchFromSelectedTeams,
    refreshScheduleFromDb,
    discoverApiMatches,
    toggleSelectAllApiFixtures,
    toggleSelectApiFixture,
    importSingleDiscoveredFixture,
    importSelectedApiFixtures,
    loadMoreTeams,
    showAllTeams,
    loadMoreSchedule,
    showAllSchedule,
    onScheduleCheckChange,
    toggleSelectAllSchedule,
    deleteSelectedScheduleMatches,
    removeAllScheduledMatches
  };
})();

// DOM Ready initialization
document.addEventListener('DOMContentLoaded', () => {
  AdminApp.init();
});


</script>
</body>
</html>

