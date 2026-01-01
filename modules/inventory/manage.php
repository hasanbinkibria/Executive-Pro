<?php 
ob_start(); // Prevents "Header already sent" errors
require_once '../../includes/header.php'; 

// 1. Permission Check
if (!has_permission('manage_inventory')) { die("Unauthorized"); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$item_name = ""; $quantity = 0; $threshold = 5;

// If editing, load the current data
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if ($data) {
        $item_name = $data['item_name'];
        $quantity = $data['quantity'];
        $threshold = $data['threshold'];
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['item_name']);
    $qty = (int)$_POST['quantity'];
    $th = (int)$_POST['threshold'];

    if ($id) {
        $sql = "UPDATE inventory SET item_name = ?, quantity = ?, threshold = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siii", $name, $qty, $th, $id);
        $action = "Updated Item: $name";
    } else {
        $sql = "INSERT INTO inventory (item_name, quantity, threshold) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $name, $qty, $th);
        $action = "Added New Item: $name";
    }

   if ($stmt->execute()) {
    write_log($action); // System ensures secure data handling [cite: 13]
    header("Location: view.php?success=1");
    exit(); // Always exit after a redirect to stop script execution [cite: 22]
}
ob_end_flush();
}
?>

<style>
    .manage-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        background: #f8fafd;
    }
    .focus-card {
        background: #ffffff;
        width: 100%;
        max-width: 550px;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: none;
    }
    .form-group {
        margin-bottom: 25px;
    }
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #34495e;
        font-size: 14px;
    }
    .styled-input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #edf2f7;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }
    .styled-input:focus {
        border-color: #3498db;
        outline: none;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }
    .helper-text {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: #94a3b8;
    }
    .submit-btn {
        width: 100%;
        padding: 14px;
        background: #2c3e50;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
        margin-top: 10px;
    }
    .submit-btn:hover {
        background: #1a252f;
    }
    .back-link {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #7f8c8d;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
    }
    .back-link:hover {
        color: #34495e;
        text-decoration: underline;
    }
</style>

<div class="manage-container">
    <div class="focus-card">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="margin: 0; color: #2c3e50; font-size: 24px; font-weight: 700;">
                <?php echo $id ? "Edit Stock Item" : "New Inventory Entry"; ?>
            </h2>
            <p style="color: #94a3b8; margin-top: 8px;">
                <?php echo $id ? "Update details for $item_name" : "Register a new asset to the company stock"; ?>
            </p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Item Description / Name</label>
                <input type="text" name="item_name" class="styled-input" 
                       value="<?php echo htmlspecialchars($item_name); ?>" 
                       placeholder="e.g. Dell Latitude 5420 Laptop" required>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Current Quantity</label>
                    <input type="number" name="quantity" class="styled-input" 
                           value="<?php echo $quantity; ?>" min="0" required>
                    <span class="helper-text">Physical stock on hand.</span>
                </div>
                
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Alert Threshold</label>
                    <input type="number" name="threshold" class="styled-input" 
                           value="<?php echo $threshold; ?>" min="1" required>
                    <span class="helper-text">Min. level for alerts.</span>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <?php echo $id ? "Update Inventory Record" : "Add to Inventory List"; ?>
            </button>
            
            <a href="view.php" class="back-link">← Return to Inventory Board</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>