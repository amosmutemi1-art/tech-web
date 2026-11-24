<?php
/**
 * Nexora Tech - Internal Lead & Inquiry Portal
 * Allows the team to review incoming client requests and project scopes.
 */

$dataFile = __DIR__ . '/data/inquiries.json';
$inquiries = [];

if (file_exists($dataFile)) {
    $content = file_get_contents($dataFile);
    $inquiries = json_decode($content, true) ?? [];
}

// Simple filter by status if requested
$statusFilter = $_GET['status'] ?? 'all';
if ($statusFilter !== 'all') {
    $inquiries = array_filter($inquiries, fn($item) => strtolower($item['status']) === strtolower($statusFilter));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Client Inquiries & Leads | Nexora Tech Admin</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .admin-header {
      background: #0f172a;
      color: #fff;
      padding: 1.5rem 0;
      border-bottom: 1px solid #1e293b;
    }
    .admin-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .filter-tabs {
      display: flex;
      gap: 0.5rem;
      margin: 1.5rem 0;
    }
    .filter-tab {
      padding: 0.5rem 1rem;
      border-radius: var(--radius-sm);
      background: var(--surface-alt);
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text-muted);
      border: 1px solid var(--border);
    }
    .filter-tab.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
    }
  </style>
</head>
<body style="background: #f8fafc;">

  <div class="admin-header">
    <div class="container admin-bar">
      <div class="brand-logo" style="color: #fff;">
        <div class="logo-icon">N</div>
        Nexora Tech <span>/ Lead Portal</span>
      </div>
      <div>
        <a href="index.php" class="btn btn-secondary" style="font-size: 0.85rem; padding: 0.4rem 0.9rem;">← Back to Main Site</a>
      </div>
    </div>
  </div>

  <main class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;">
      <div>
        <h1 style="font-size: 1.75rem; margin-bottom: 0.25rem;">Incoming Project Inquiries</h1>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Review client project desires, estimated budgets, and contact details.</p>
      </div>
      <div>
        <span class="badge badge-primary"><?php echo count($inquiries); ?> Total Inquiries</span>
      </div>
    </div>

    <!-- Filter navigation -->
    <div class="filter-tabs">
      <a href="admin.php?status=all" class="filter-tab <?php echo $statusFilter === 'all' ? 'active' : ''; ?>">All Leads</a>
      <a href="admin.php?status=New" class="filter-tab <?php echo $statusFilter === 'New' ? 'active' : ''; ?>">New</a>
      <a href="admin.php?status=Contacted" class="filter-tab <?php echo $statusFilter === 'Contacted' ? 'active' : ''; ?>">Contacted</a>
    </div>

    <div class="admin-table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>Reference ID</th>
            <th>Client & Company</th>
            <th>Desired Service</th>
            <th>Budget Scope</th>
            <th>Message / Project Scope</th>
            <th>Received Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($inquiries)): ?>
            <tr>
              <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                No inquiries found under this filter.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($inquiries as $lead): ?>
              <tr>
                <td><strong><?php echo htmlspecialchars($lead['id']); ?></strong></td>
                <td>
                  <strong><?php echo htmlspecialchars($lead['name']); ?></strong><br>
                  <a href="mailto:<?php echo htmlspecialchars($lead['email']); ?>" style="color: var(--primary); font-size: 0.85rem;">
                    <?php echo htmlspecialchars($lead['email']); ?>
                  </a><br>
                  <small style="color: var(--text-muted);"><?php echo htmlspecialchars($lead['company'] ?? 'N/A'); ?></small>
                </td>
                <td>
                  <span class="badge" style="background: #e0f2fe; color: #0369a1;">
                    <?php echo htmlspecialchars($lead['service']); ?>
                  </span>
                </td>
                <td><strong><?php echo htmlspecialchars($lead['budget']); ?></strong></td>
                <td style="max-width: 320px; white-space: pre-wrap; font-size: 0.85rem; color: #334155;">
                  <?php echo nl2br(htmlspecialchars($lead['message'])); ?>
                </td>
                <td style="font-size: 0.85rem; color: var(--text-muted);">
                  <?php echo htmlspecialchars($lead['created_at']); ?>
                </td>
                <td>
                  <span class="status-badge <?php echo htmlspecialchars($lead['status'] ?? 'New'); ?>">
                    <?php echo htmlspecialchars($lead['status'] ?? 'New'); ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

</body>
</html>
