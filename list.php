<?php
include "db.php"; // DB connection

// --- Pagination Settings ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- Search Filter ---
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// --- Count total records with search ---
$sqlCount = "SELECT COUNT(*) AS total FROM appointments";
if ($search != "") {
    $sqlCount .= " WHERE name LIKE '%" . $mysqli->real_escape_string($search) . "%'";
}
$totalRes = $mysqli->query($sqlCount);
$totalRow = $totalRes->fetch_assoc();
$total = $totalRow['total'];
$totalPages = ceil($total / $limit);

// --- Fetch records with search + pagination ---
$sql = "SELECT * FROM appointments";
if ($search != "") {
    $sql .= " WHERE name LIKE '%" . $mysqli->real_escape_string($search) . "%'";
}
$sql .= " ORDER BY date, time LIMIT $limit OFFSET $offset";
$res = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointments List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.19.0/dist/xlsx.full.min.js"></script>
  <style>
    body { background: #fdfdfe; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    h2 { background: linear-gradient(90deg, #a2d2ff, #ffc8dd); color: #fff; border-radius: 12px; padding: 15px; text-align: center; }
    .card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .table thead th { background: linear-gradient(90deg, #a2d2ff, #ffc8dd) !important; color: #fff !important; text-transform: uppercase; }
    .table tbody tr:hover { background: #f8f9ff; }
    .btn-warning { background-color: #ffafcc; border: none; color: #fff; }
    .btn-warning:hover { background-color: #ff85b3; }
    .btn-danger { background-color: #a2d2ff; border: none; color: #fff; }
    .btn-danger:hover { background-color: #7ab8f5; }
    .pagination .page-item.active .page-link { background: linear-gradient(90deg, #a2d2ff, #ffc8dd); border: none; }
    .modal-header { background: linear-gradient(90deg, #a2d2ff, #ffc8dd); color: #fff; }
    .btn-primary { background: linear-gradient(90deg, #a2d2ff, #ffc8dd); border: none; }
    .btn-primary:hover { background: linear-gradient(90deg, #ffc8dd, #a2d2ff); }

    /* Gradient buttons */
    .btn-gradient-home {
        background: linear-gradient(90deg, #0dcaf0, #ff7eb9);
        border: none;
        color: white;
        font-weight: 500;
        padding: 8px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: transform 0.2s ease-in-out;
    }
    .btn-gradient-home:hover {
        background: linear-gradient(90deg, #ff7eb9, #0dcaf0);
        color: white;
        transform: scale(1.05);
    }
  </style>
</head>
<body class="container py-4">

  <h2>📋 All Appointments</h2>

  <!-- Toolbar -->
  <div class="d-flex justify-content-end mb-3 gap-2 flex-wrap">
    <button id="printBtn" class="btn btn-gradient-home">🖨️ Print</button>

    <a href="export.php" class="btn btn-gradient-home">📥 Export All</a>
  </div>

  <!-- Search Bar -->
  <div class="d-flex justify-content-center mb-3">
    <div class="input-group w-50">
      <input type="text" id="searchBox" class="form-control" placeholder="Search by Name...">
      <button class="btn btn-primary" id="searchBtn">🔍</button>
    </div>
  </div>

  <!-- Table -->
  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-bordered text-center mb-0">
        <thead>
          <tr>
            <th>Name</th>
            <th>Date</th>
            <th>Time</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($res->num_rows > 0): ?>
            <?php while($row = $res->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['time'] ?></td>
                <td>
                  <a href="javascript:void(0);" class="btn btn-warning btn-sm editBtn"
                     data-id="<?= $row['id'] ?>"
                     data-name="<?= htmlspecialchars($row['name']) ?>"
                     data-date="<?= $row['date'] ?>"
                     data-time="<?= $row['time'] ?>">Edit</a>
                  <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm deleteBtn" data-id="<?= $row['id'] ?>">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
              <tr><td colspan="4">No appointments found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pagination -->
  <nav aria-label="Page navigation">
    <ul class="pagination justify-content-center mt-3">
      <?php if ($page > 1): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>">« Prev</a>
        </li>
      <?php endif; ?>
      <?php for ($i=1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= ($i==$page)?'active':'' ?>">
          <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <?php if ($page < $totalPages): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>">Next »</a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary">🏠 Back to Home</a>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
  // DELETE
  $(document).on("click",".deleteBtn", function(e){
    e.preventDefault();
    if(!confirm("Delete this appointment?")) return;
    let id=$(this).data("id");
    $.post("delete.php",{id:id}, function(res){
        if(res==="deleted"){ alert("Deleted"); location.reload(); }
        else{ alert("Delete failed"); }
    });
  });

  // EDIT MODAL
  $(document).on("click",".editBtn",function(){
    $("#editId").val($(this).data("id"));
    $("#editName").val($(this).data("name"));
    $("#editDate").val($(this).data("date"));
    $("#editTime").val($(this).data("time"));
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
  });

  $("#editForm").submit(function(e){
    e.preventDefault();
    $.post("update.php",$(this).serialize(),function(res){
        if(res==="success"){ alert("Updated!"); location.reload(); }
        else if(res==="taken"){ alert("This slot is already taken!"); }
        else{ alert("Update Failed"); }
    });
  });

  // SEARCH
  $("#searchBtn").click(function(){
    let query = $("#searchBox").val();
    $.post("search.php", {search: query}, function(data){
      $("table tbody").html(data); // Replace table rows
    });
  });

  // PRINT current table
// PRINT current table with S.No. and without Actions
$("#printBtn").click(function(){
    // Clone the table
    let tableClone = $(".card table").clone();

    // Remove the Actions column (last column)
    tableClone.find("thead th:last-child, tbody td:last-child").remove();

    // Add S.No. header
    tableClone.find("thead tr").prepend("<th>S.No.</th>");

    // Add serial numbers to tbody
    tableClone.find("tbody tr").each(function(index){
        $(this).prepend("<td>" + (index + 1) + "</td>");
    });

    // Prepare print contents
    let printContents = '<div class="card">' + tableClone.prop('outerHTML') + '</div>';
    let originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
});


  // EXPORT visible table


$("#exportAllBtn").click(function(){
    $.ajax({
        type: "GET",
        url: "export.php",
        dataType: "json",
        success: function(data){
            if(data.length === 0){
                alert("No appointments to export");
                return;
            }
            let wb = XLSX.utils.book_new();
            let ws = XLSX.utils.json_to_sheet(data);
            XLSX.utils.book_append_sheet(wb, ws, "All Appointments");
            XLSX.writeFile(wb, "all_appointments.xlsx");
        },
        error: function(){
            alert("Failed to fetch data for export.");
        }
    });
});
  </script>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-2"><input type="text" class="form-control" name="name" id="editName" required></div>
                    <div class="mb-2"><input type="date" class="form-control" name="date" id="editDate" required></div>
                    <div class="mb-2"><input type="time" class="form-control" name="time" id="editTime" required></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
  </div>

</body>
</html>
