<?php
session_start();
?>
<link rel="stylesheet" href="../CSS/main.css">
<link rel="stylesheet" href="../CSS/system_log_frame.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="employee-container">
  <div class="employee-header">
    <div class="vms-log-header-flex">
      <i class="fas fa-list" style="font-size:2rem;color:#4facfe;"></i>
      <h2>System Log</h2>
    </div>
    <div class="header-actions">
      <button class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
      <button class="btn btn-success"><i class="fas fa-download"></i> Export</button>
    </div>
  </div>

  <div class="stats-grid vms-log-stats-grid">
    <div class="stat-card">
      <i class="fas fa-history"></i>
      <div><h3>1,200</h3><p>Total Logs</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-user-check"></i>
      <div><h3>50</h3><p>Active Users</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-exclamation-triangle"></i>
      <div><h3>3</h3><p>Warnings</p></div>
    </div>
  </div>

  <div class="dashboard-card vms-log-dashboard-card">
    <i class="fas fa-clipboard-list vms-log-dashboard-icon"></i>
    <h1 class="vms-log-dashboard-title">System Log</h1>
    <p class="vms-log-dashboard-subtitle">
      System audit logs, user activity tracking, and error reporting are currently in development.
    </p>
    <div class="vms-log-coming-soon-row">
      <div class="coming-soon-badge">
        <i class="fas fa-search vms-log-coming-soon-icon-search"></i>
        <span>Searchable log history</span>
      </div>
      <div class="coming-soon-badge">
        <i class="fas fa-user-shield vms-log-coming-soon-icon-shield"></i>
        <span>User activity tracking</span>
      </div>
      <div class="coming-soon-badge">
        <i class="fas fa-bug vms-log-coming-soon-icon-bug"></i>
        <span>Error and audit reports</span>
      </div>
    </div>
    <p class="vms-log-dashboard-footer">
      Stay tuned for upcoming features in system logging.
    </p>
  </div>

  <div class="vms-log-section-wrap">
    <div class="vms-log-section-top">
      <div>
        <h2 class="vms-log-section-heading">Log History</h2>
        <p class="vms-log-section-description">Showing all transactions recorded in the <code>log</code> table.</p>
      </div>
      <div class="vms-log-section-actions">
        <button class="btn btn-primary" type="button" disabled title="Filter UI not implemented yet">Filter</button>
        <button class="btn btn-success" type="button" disabled title="Export UI not implemented yet">Export</button>
      </div>
    </div>

    <div class="table-container vms-log-table-container table-scroll">

      <?php
        require_once '../CONNECTION/db.php';

        $sql = "SELECT l.log_id, a.username, l.activity, l.date_time
                FROM log l
                LEFT JOIN account a ON a.acc_no = l.acc_no
                ORDER BY l.date_time DESC";

        $rows = [];
        try {
          $stmt = $pdo->query($sql);
          $rows = $stmt->fetchAll();
        } catch (Throwable $e) {
          $rows = [];
        }
      ?>

      <table id="logTable" class="vms-log-table">
        <thead>
          <tr>
            <th class="vms-log-th">Log ID</th>
            <th class="vms-log-th">User</th>
            <th class="vms-log-th">Activity</th>
            <th class="vms-log-th">Date &amp; Time</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($rows)) : ?>
            <?php foreach ($rows as $r) : ?>
              <tr>
                <td class="vms-log-td">
                  <?php echo htmlspecialchars((string)($r['log_id'] ?? '')); ?>
                </td>
                <td class="vms-log-td">
                  <?php echo htmlspecialchars((string)($r['username'] ?? 'Unknown')); ?>
                </td>
                <td class="vms-log-td">
                  <?php echo htmlspecialchars((string)($r['activity'] ?? '')); ?>
                </td>
                <td class="vms-log-td">
                  <?php echo htmlspecialchars((string)($r['date_time'] ?? '')); ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else : ?>
            <tr>
              <td colspan="4" class="vms-log-empty-td">
                No log records found.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

