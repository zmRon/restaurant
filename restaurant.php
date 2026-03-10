<?php
require 'insertrestau.php';
require 'updaterestau.php';
require 'deleterestau.php';
require 'selectrestau.php';

$page = $_GET['page'] ?? 'orders';
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid #f0f0f0;
            padding: 1.5rem 1.5rem 0 1.5rem;
        }
        
        .nav-tabs {
            border-bottom: none;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            margin-right: 10px;
            border-radius: 10px 10px 0 0;
            transition: all 0.3s ease;
        }
        
        .nav-tabs .nav-link:hover {
            color: #0d6efd;
            background: rgba(13, 110, 253, 0.05);
        }
        
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            background: white;
            border-bottom: 3px solid #0d6efd;
            font-weight: 600;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            border: 1px solid #e9ecef;
        }
        
        .form-section h4 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section h4 i {
            color: #0d6efd;
            font-size: 1.5rem;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        
        .btn {
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-dark {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-dark:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary {
            background: #0d6efd;
        }
        
        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        
        .btn-danger {
            background: #dc3545;
        }
        
        .btn-danger:hover {
            background: #bb2d3b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5c636a;
        }
        
        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
            border-radius: 8px;
            margin: 0 2px;
        }
        
        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .table thead th {
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 1rem;
            border: none;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
            font-weight: 400;
        }
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .badge-success {
            background: #d1e7dd;
            color: #0f5132;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        hr {
            margin: 2rem 0;
            border: 1px solid #e9ecef;
            opacity: 0.5;
        }
        
        .cancel-btn {
            background: #6c757d;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .cancel-btn:hover {
            background: #5c636a;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        }
        
        .total-amount {
            font-weight: 600;
            color: #198754;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1rem;
            }
            
            .table {
                font-size: 0.9rem;
            }
            
            .btn-sm {
                padding: 0.3rem 0.5rem;
                font-size: 0.8rem;
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        
        /* Alert styles */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem;
            margin-bottom: 1.5rem;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #842029;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .alert-info {
            background: #cff4fc;
            color: #055160;
        }
    </style>
</head>
<body style="background-color: skyblue;">
    <div class="container mt-5">
    <div class="card shadow-lg">

    <div class="card-header bg-white">
    <ul class="nav nav-tabs card-header-tabs">
      <li class="nav-item">
        <a class="nav-link <?= $page== 'orders'?'active':''?>" href="?page=orders">Orders</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $page== 'customers'?'active':''?>" href="?page=customers">Customers</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $page== 'menuitems'?'active':''?>" href="?page=menuitems">Menu Items</a>
      </li>
    </ul>
  </div>
  <div class="card-body">

<?php if($page == 'orders'): ?>
    
<?php
// Check if we're in edit mode
$editing = isset($_GET['edit']) && isset($_GET['id']) ? true : false;
$order_to_edit = null;

// If editing, find the order to edit
if($editing) {
    $edit_id = $_GET['id'];
    foreach($orders as $ord) {
        if($ord['order_id'] == $edit_id) {
            $order_to_edit = $ord;
            break;
        }
    }
    // If order not found, exit edit mode
    if(!$order_to_edit) {
        $editing = false;
    }
}
?>

<h4 class="mb-4"><?= $editing ? 'Edit Order' : 'Place New Order' ?></h4>

<form method="POST" action="<?= $editing ? 'updaterestau.php' : 'insertrestau.php' ?>" class="row g-3 align-items-end">
    <?php if($editing && $order_to_edit): ?>
        <input type="hidden" name="order_id" value="<?= $order_to_edit['order_id'] ?>">
    <?php endif; ?>
    
    <div class="col-md-4">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-select" required>
            <?php foreach($customers as $customer): ?>
                <option value="<?= $customer['customer_id']; ?>"
                    <?= ($editing && $order_to_edit && isset($order_to_edit['customer_id']) && $order_to_edit['customer_id'] == $customer['customer_id']) ? 'selected' : '' ?>>
                    <?= $customer['first_name']." ".$customer['last_name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Menu Item</label>
        <select name="item_id" class="form-select" required>
            <?php foreach($menuitems as $item): ?>
                <option value="<?= $item['item_id']; ?>"
                    <?= ($editing && $order_to_edit && isset($order_to_edit['item_id']) && $order_to_edit['item_id'] == $item['item_id']) ? 'selected' : '' ?>>
                    <?= $item['dish_name']; ?> (₱<?= $item['price']; ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
        
    <div class="col-md-2">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" 
               value="<?= $editing && $order_to_edit && isset($order_to_edit['quantity']) ? $order_to_edit['quantity'] : '' ?>" required>
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button type="submit" name="<?= $editing ? 'update_order' : 'submit_order' ?>" class="btn btn-dark w-100 h-100">
            <?= $editing ? 'Update Order' : 'Submit Order' ?>
        </button>
    </div>
    
    <?php if($editing): ?>
        <div class="col-md-12 mt-2">
            <a href="?page=orders" class="btn btn-secondary">Cancel</a>
        </div>
    <?php endif; ?>
</form>

<hr>

<table class="table table-hover text-center align-middle">
    <thead class="table-secondary">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Dish</th>
        <th>Total</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    </thead>

<tbody>
    <?php foreach($orders as $order): ?>
    <tr>
        <td>#<?= $order['order_id']; ?></td>
        <td><?= $order['first_name']." ".$order['last_name']; ?></td>
        <td><?= $order['dish_name']; ?> (x<?= $order['quantity']; ?>)</td>
        <td>₱<?= number_format($order['price'] * $order['quantity'], 2); ?></td>
        <td><?= date("M d, H:i", strtotime($order['order_date'])); ?></td>
        <td>
            <a href="?page=orders&edit=1&id=<?= $order['order_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="deleterestau.php?type=order&id=<?= $order['order_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>
</table>

<?php elseif($page == 'customers'): ?>

<?php
$editing = isset($_GET['edit']) ? true : false;
$customer_to_edit = null;

if($editing && isset($_GET['id'])) {
    foreach($customers as $cust) {
        if($cust['customer_id'] == $_GET['id']) {
            $customer_to_edit = $cust;
            break;
        }
    }
}
?>

<h4 class="mb-4"><?= $editing ? 'Edit Customer' : 'Add Customer' ?></h4>
<form method="POST" action="<?= $editing ? 'updaterestau.php' : 'insertrestau.php' ?>" class="row g-3 align-items-end">
    <?php if($editing && $customer_to_edit): ?>
        <input type="hidden" name="customer_id" value="<?= $customer_to_edit['customer_id'] ?>">
    <?php endif; ?>
    
    <div class="col-md-3">
        <label class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-control" value="<?= $editing && $customer_to_edit ? $customer_to_edit['first_name'] : '' ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control" value="<?= $editing && $customer_to_edit ? $customer_to_edit['last_name'] : '' ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone_number" class="form-control" value="<?= $editing && $customer_to_edit ? $customer_to_edit['phone_number'] : '' ?>" required>
    </div>
    <div class="col-md-3">
        <button type="submit" name="<?= $editing ? 'update_customer' : 'submit_customer' ?>" class="btn btn-dark w-100 h-100">
            <?= $editing ? 'Update Customer' : 'Add Customer' ?>
        </button>
    </div>
    <?php if($editing): ?>
        <div class="col-md-12">
            <a href="restaurant.php?page=customers" class="btn btn-secondary">Cancel</a>
        </div>
    <?php endif; ?>
</form>

<hr>

<table class="table table-hover text-center align-middle">
    <thead class="table-secondary">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Phone</th>
        <th>Action</th>
        </tr>
</thead>
<tbody>
    <?php foreach($customers as $customer): ?>
    <tr>
        <td>#<?= $customer['customer_id']; ?></td>
        <td><?= $customer['first_name']; ?></td>
        <td><?= $customer['last_name']; ?></td>
        <td><?= $customer['phone_number']; ?></td>
        <td>
            <a href="restaurant.php?page=customers&edit=1&id=<?= $customer['customer_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="deleterestau.php?type=customer&id=<?= $customer['customer_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>
    </table>

<?php elseif($page == 'menuitems'): ?>

<?php
$editing = isset($_GET['edit']) ? true : false;
$menuitem_to_edit = null;

if($editing && isset($_GET['id'])) {
    foreach($menuitems as $item) {
        if($item['item_id'] == $_GET['id']) {
            $menuitem_to_edit = $item;
            break;
        }
    }
}
?>

<h4 class="mb-4"><?= $editing ? 'Edit Menu Item' : 'Add Menu Item' ?></h4>
<form method="POST" action="<?= $editing ? 'updaterestau.php' : 'insertrestau.php' ?>" class="row g-3 align-items-end">
    <?php if($editing && $menuitem_to_edit): ?>
        <input type="hidden" name="item_id" value="<?= $menuitem_to_edit['item_id'] ?>">
    <?php endif; ?>
    
    <div class="col-md-4">
        <label class="form-label">Dish Name</label>
        <input type="text" name="dish_name" class="form-control" value="<?= $editing && $menuitem_to_edit ? $menuitem_to_edit['dish_name'] : '' ?>" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= $editing && $menuitem_to_edit ? $menuitem_to_edit['price'] : '' ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="<?= $editing && $menuitem_to_edit ? $menuitem_to_edit['category'] : '' ?>" required>
    </div>
    <div class="col-md-3">
        <button type="submit" name="<?= $editing ? 'update_menu_item' : 'submit_menu_item' ?>" class="btn btn-dark w-100 h-100">
            <?= $editing ? 'Update Menu Item' : 'Add Menu Item' ?>
        </button>
    </div>
    <?php if($editing): ?>
        <div class="col-md-12">
            <a href="restaurant.php?page=menuitems" class="btn btn-secondary">Cancel</a>
        </div>
    <?php endif; ?>
</form>

<hr>

<table class="table table-hover text-center align-middle">
    <thead class="table-secondary">
    <tr>
        <th>ID</th>
        <th>Dish Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach($menuitems as $item): ?>
    <tr>
        <td>#<?= $item['item_id']; ?></td>
        <td><?= $item['dish_name']; ?></td>
        <td>₱<?= number_format($item['price'], 2); ?></td>
        <td><?= $item['category'];?></td>
        <td>
           <a href="restaurant.php?page=menuitems&edit=1&id=<?= $item['item_id'] ?>" class="btn btn-primary btn-sm">Edit</a> |
            <a href="deleterestau.php?type=menuitem&id=<?= $item['item_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    </table>

<?php endif; ?>


  </div>
</div>
</div>


  </body>
</html>