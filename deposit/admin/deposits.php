<?php
/**
 * /deposit/admin/deposits.php
 * Clean administrator Mobile Money deposit verification queue.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$db = getDB();
ensureDepositSchema($db);
$admin = requireDepositAdmin($db, false);
$csrf = getDepositCsrfToken();

$statusFilter = $_GET['status'] ?? 'pending';
if (!in_array($statusFilter, ['pending', 'approved', 'declined', 'all'], true)) {
    $statusFilter = 'pending';
}

$sql = "
    SELECT d.id, d.deposit_ref, d.network, d.amount, d.bonus_amount, d.txn_reference,
           d.payer_account, d.receiving_number, d.status, d.created_at, d.reviewed_at, d.review_note,
           u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
           pg.name AS gateway_name
    FROM deposits d
    JOIN users u ON u.id = d.user_id
    LEFT JOIN payment_gateways pg ON pg.id = d.gateway_id
";
if ($statusFilter !== 'all') {
    $sql .= " WHERE d.status = :status ";
}
$sql .= " ORDER BY d.created_at DESC LIMIT 150";

$stmt = $db->prepare($sql);
if ($statusFilter !== 'all') {
    $stmt->bindValue(':status', $statusFilter);
}
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Deposit Verification &middot; Stake Prime Admin</title>
  <link rel="stylesheet" href="../assets/css/deposit.css">
  <style>
    body { padding: 24px 16px; display: block; }
    .adm-wrap { max-width: 1080px; margin: 0 auto; }
    .adm-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
    .adm-title { font-size: 20px; font-weight: 700; letter-spacing: -0.02em; margin: 0; }
    .adm-sub { font-size: 13px; color: var(--text-secondary); margin: 4px 0 0; }
    .adm-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    .adm-tab { padding: 8px 14px; border-radius: 10px; border: 1px solid var(--border); background: var(--bg-secondary); color: var(--text-secondary); font-size: 13px; font-weight: 600; text-decoration: none; }
    .adm-tab.active { background: var(--green-primary); color: #fff; border-color: var(--green-primary); }
    .adm-table-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: 14px; background: var(--bg-card); }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { text-align: left; padding: 13px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    th { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); background: var(--bg-secondary); font-weight: 600; }
    tr:last-child td { border-bottom: 0; }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12.5px; }
    .pill { display: inline-flex; align-items: center; padding: 4px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
    .pill-pending { background: rgba(245, 158, 11, 0.14); color: #b45309; }
    .pill-approved { background: rgba(19, 138, 80, 0.14); color: var(--green-primary); }
    .pill-declined { background: rgba(220, 69, 69, 0.14); color: var(--danger); }
    .act-row { display: flex; gap: 8px; }
    .btn-sm { padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; border: 1px solid transparent; cursor: pointer; }
    .btn-approve { background: var(--green-primary); color: #fff; }
    .btn-approve:hover { background: var(--green-deep); }
    .btn-reject { background: transparent; border-color: var(--border); color: var(--danger); }
    .btn-reject:hover { border-color: var(--danger); background: rgba(220, 69, 69, 0.06); }
  </style>
</head>
<body>
  <div class="adm-wrap">
    <div class="adm-top">
      <div>
        <h1 class="adm-title">Mobile Money Deposit Verification</h1>
        <p class="adm-sub">Independently verify submitted MoMo references against provider records before approving.</p>
      </div>
      <div style="display:flex;gap:10px;align-items:center;">
        <a href="../../admin/index.php#deposit-request" class="adm-tab">Main Admin Dashboard</a>
        <button type="button" id="themeBtn" class="icon-btn" aria-label="Toggle theme"></button>
      </div>
    </div>

    <div class="adm-tabs">
      <a href="?status=pending" class="adm-tab <?= $statusFilter === 'pending' ? 'active' : '' ?>">Pending</a>
      <a href="?status=approved" class="adm-tab <?= $statusFilter === 'approved' ? 'active' : '' ?>">Approved</a>
      <a href="?status=declined" class="adm-tab <?= $statusFilter === 'declined' ? 'active' : '' ?>">Rejected</a>
      <a href="?status=all" class="adm-tab <?= $statusFilter === 'all' ? 'active' : '' ?>">All</a>
    </div>

    <div class="adm-table-wrap">
      <table>
        <thead>
          <tr>
            <th>Deposit Ref</th>
            <th>Player</th>
            <th>Network</th>
            <th>Amount</th>
            <th>Receiving Account</th>
            <th>Submitted Txn Ref</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr>
              <td colspan="8" style="text-align:center;padding:36px;color:var(--text-secondary);">No deposit records found in this view.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <tr data-row-id="<?= (int)$r['id'] ?>">
                <td class="mono"><strong><?= h($r['deposit_ref']) ?></strong><br><span style="color:var(--text-secondary);font-size:11px;"><?= h($r['created_at']) ?></span></td>
                <td>
                  <strong><?= h($r['user_name']) ?></strong><br>
                  <span style="color:var(--text-secondary);font-size:11.5px;"><?= h($r['user_email']) ?></span>
                </td>
                <td><?= h($r['network'] ?: $r['gateway_name'] ?: 'Mobile Money') ?></td>
                <td><strong>GHS <?= number_format((float)$r['amount'], 2) ?></strong></td>
                <td class="mono"><?= h($r['receiving_number'] ?: '—') ?></td>
                <td class="mono">
                  <?php if (!empty($r['txn_reference'])): ?>
                    <strong style="color:var(--green-primary);"><?= h($r['txn_reference']) ?></strong>
                  <?php else: ?>
                    <span style="color:var(--text-secondary);">Awaiting customer ref</span>
                  <?php endif; ?>
                </td>
                <td><span class="pill pill-<?= h($r['status']) ?>"><?= $r['status'] === 'declined' ? 'Rejected' : ucfirst(h($r['status'])) ?></span></td>
                <td>
                  <?php if ($r['status'] === 'pending'): ?>
                    <div class="act-row">
                      <button type="button" class="btn-sm btn-approve" onclick="verifyDeposit(<?= (int)$r['id'] ?>, 'approve', this)">Approve</button>
                      <button type="button" class="btn-sm btn-reject" onclick="verifyDeposit(<?= (int)$r['id'] ?>, 'reject', this)">Reject</button>
                    </div>
                  <?php else: ?>
                    <span style="color:var(--text-secondary);font-size:12px;"><?= h($r['reviewed_at'] ?: 'Processed') ?></span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    const CSRF = <?= json_encode($csrf) ?>;
    const htmlEl = document.documentElement;
    function applySavedTheme() {
      let pref = 'light';
      try {
        const stored = localStorage.getItem('bs_theme');
        if (stored) {
          const parsed = JSON.parse(stored);
          if (parsed === 'dark' || parsed === 'light') pref = parsed;
          else if (parsed === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches) pref = 'dark';
        } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
          pref = 'dark';
        }
      } catch (e) {}
      htmlEl.setAttribute('data-theme', pref);
      const btn = document.getElementById('themeBtn');
      if (btn) {
        btn.innerHTML = pref === 'dark'
          ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>'
          : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>';
      }
    }
    applySavedTheme();
    document.getElementById('themeBtn')?.addEventListener('click', () => {
      const next = htmlEl.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem('bs_theme', JSON.stringify(next)); } catch (e) {}
      applySavedTheme();
    });

    async function verifyDeposit(id, decision, btn) {
      let reason = '';
      if (decision === 'reject') {
        reason = prompt('Enter reason for rejecting this deposit:', 'Transaction reference not found in Mobile Money statement.');
        if (reason === null) return;
      } else {
        if (!confirm('Confirm that you have independently verified this Mobile Money transaction and want to credit the user wallet?')) {
          return;
        }
      }
      btn.disabled = true;
      try {
        const res = await fetch('verify-deposit.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ deposit_id: id, decision, reason, csrf_token: CSRF })
        });
        const data = await res.json();
        if (data.ok) {
          location.reload();
        } else {
          alert(data.msg || 'Action failed.');
          btn.disabled = false;
        }
      } catch (e) {
        alert('Network error.');
        btn.disabled = false;
      }
    }
  </script>
</body>
</html>
