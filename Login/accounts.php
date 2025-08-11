<div class="container">
    <div class="header-bar">
        <h2>Accounts Management</h2>
        <a href="admin_dashboard.php" class="btn-dashboard">← Back to Dashboard</a>
    </div>

    <!-- Transaction Form -->
    <div class="card form-card">
        <h3>Add New Transaction</h3>
        <form method="POST" action="accounts.php">
            <label>Transaction Type:</label>
            <select name="type" required>
                <option value="Purchase">Purchase</option>
                <option value="Expense">Expense</option>
                <option value="Payment">Payment</option>
            </select>

            <label>Description:</label>
            <input type="text" name="description" placeholder="Enter description" required>

            <label>Amount (₹):</label>
            <input type="number" step="0.01" name="amount" placeholder="0.00" required>

            <input type="submit" value="Add Transaction">
        </form>
    </div>

    <!-- Transaction List -->
    <h3 style="margin-top:30px;">Recent Transactions</h3>
    <div class="transaction-grid">
        <?php
        $conn = new mysqli('localhost', 'root', '', 'patient_registration');

        if (isset($_GET['delete_id'])) {
            $delete_id = intval($_GET['delete_id']);
            $conn->query("DELETE FROM accounts WHERE id = $delete_id");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['type'])) {
            $type = $_POST['type'];
            $desc = $_POST['description'];
            $amt = $_POST['amount'];
            $stmt = $conn->prepare("INSERT INTO accounts (type, description, amount) VALUES (?, ?, ?)");
            $stmt->bind_param("ssd", $type, $desc, $amt);
            $stmt->execute();
        }

        $result = $conn->query("SELECT id, type, description, amount, timestamp FROM accounts ORDER BY timestamp DESC");

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='transaction-card'>
                    <div class='transaction-type {$row['type']}'>".htmlspecialchars($row['type'])."</div>
                    <div class='transaction-desc'>".htmlspecialchars($row['description'])."</div>
                    <div class='transaction-amt'>₹ ".number_format($row['amount'], 2)."</div>
                    <div class='transaction-date'>".date("d M Y, h:i A", strtotime($row['timestamp']))."</div>
                    <a href='accounts.php?delete_id={$row['id']}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this transaction?');\">🗑️ Delete</a>
                </div>
                ";
            }
        } else {
            echo "<p>No transactions recorded yet.</p>";
        }

        $conn->close();
        ?>
    </div>
</div>

<style>
body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: #f4f6f9;
    color: #2d2d2d;
    padding: 10px;
}

/* Container */
.container {
    max-width: 1100px;
    margin: auto;
}

/* Header Bar */
.header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.btn-dashboard {
    background: #1976d2;
    color: white;
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
}
.btn-dashboard:hover {
    background: #1565c0;
}

/* Card Layout */
.card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.08);
    margin-bottom: 20px;
}

/* Form Card */
.form-card input,
.form-card select {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.form-card input[type="submit"] {
    background: #4caf50;
    color: white;
    border: none;
    cursor: pointer;
}
.form-card input[type="submit"]:hover {
    background: #43a047;
}

/* Transaction Grid */
.transaction-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 15px;
}

/* Transaction Card */
.transaction-card {
    background: white;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0px 2px 5px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
}

.transaction-type {
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 4px;
    color: white;
    width: fit-content;
    font-size: 14px;
}
.transaction-type.Purchase { background: #2196f3; }
.transaction-type.Expense { background: #e53935; }
.transaction-type.Payment { background: #43a047; }

.transaction-desc {
    margin-top: 10px;
    font-size: 15px;
}
.transaction-amt {
    font-size: 18px;
    font-weight: bold;
    margin: 8px 0;
}
.transaction-date {
    font-size: 13px;
    color: #777;
    margin-bottom: 8px;
}

.delete-btn {
    color: red;
    text-decoration: none;
    font-size: 14px;
    margin-top: auto;
}
.delete-btn:hover {
    opacity: 0.7;
}
</style>
