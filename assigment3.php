<?php
$students = [
    ['stdNo'=>'20003','stdName'=>'Ahmed Ali','stdEmail'=>'ahmed@gmail.com','stdGAP'=>88.7,'gender'=>'M'],
    ['stdNo'=>'30304','stdName'=>'Mona Khalid','stdEmail'=>'mona@gmail.com','stdGAP'=>78.5,'gender'=>'F'],
    ['stdNo'=>'10002','stdName'=>'Bilal Hmaza','stdEmail'=>'bilal@gmail.com','stdGAP'=>98.7,'gender'=>'M'],
    ['stdNo'=>'10005','stdName'=>'Said Ali','stdEmail'=>'said@gmail.com','stdGAP'=>98.7,'gender'=>'M'],
    ['stdNo'=>'10007','stdName'=>'Mohammed Ahmed','stdEmail'=>'mohamed@gmail.com','stdGAP'=>68.7,'gender'=>'M'],
    ['stdNo'=>'20008','stdName'=>'Raghad Sbehat','stdEmail'=>'raghad@gmail.com','stdGAP'=>95.4,'gender'=>'F'],
];

$total = count($students);
$maxGPA = max(array_column($students,'stdGAP'));
$minGPA = min(array_column($students,'stdGAP'));
$avgGPA = round(array_sum(array_column($students,'stdGAP')) / $total,1);

// عدد الذكور والإناث
$maleCount = count(array_filter($students, fn($s) => $s['gender'] === 'M'));
$femaleCount = count(array_filter($students, fn($s) => $s['gender'] === 'F'));

// الطالب صاحب أعلى معدل
$topStudent = array_reduce($students, function($carry, $item) {
    return ($carry === null || $item['stdGAP'] > $carry['stdGAP']) ? $item : $carry;
});

// نسبة النجاح (70 فأكثر)
$passed = count(array_filter($students, fn($s) => $s['stdGAP'] >= 70));
$failed = $total - $passed;
$successRate = round(($passed / $total) * 100,1);

// ترتيب الطلاب حسب المعدل من الأعلى للأدنى
usort($students, fn($a,$b) => $b['stdGAP'] <=> $a['stdGAP']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Students list</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Fonts + Bootstrap -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { font-family:'Cairo',sans-serif; background:#f5f7fa; }
    .navbar { background:#2563eb; }
    .navbar .nav-link, .navbar-brand { color:#fff !important; font-weight:600; }
    .sidebar {
      background: linear-gradient(180deg,#4f46e5,#2563eb);
      min-height:100vh; padding:30px 15px; color:#fff;
      display:flex; flex-direction:column; align-items:center;
    }
    .sidebar-card {
      text-align:center; width:100%;
      background: linear-gradient(180deg,#4f46e5,#2563eb);
      border-radius:20px; padding:25px 15px;
      box-shadow:0 8px 20px rgba(0,0,0,.2);
      transition:.3s;
    }
    .sidebar-card img {
      width:90px; height:90px; border-radius:50%;
      border:3px solid #fff; margin-bottom:15px;
    }
    .stat-box {
      background: rgba(255,255,255,.15);
      border-radius:12px; padding:8px; margin-top:10px;
      font-size:0.9rem;
    }
    .student-card {
      border-radius:20px; background:#fff;
      box-shadow: 0 8px 20px rgba(37, 99, 235,.15);
      transition:.3s; display:flex; flex-direction:column;
    }
    .student-card:hover { transform: translateY(-6px); box-shadow: 0 15px 30px rgba(37, 99, 235,.25); }
    .student-card img.avatar { width:70px; }
    .gpa-badge { font-weight:700; padding:4px 10px; border-radius:12px; font-size:.9rem; color:#fff; }
    .gpa-green { background:linear-gradient(135deg,#22c55e,#16a34a); }
    .gpa-yellow{ background:linear-gradient(135deg,#facc15,#eab308); color:#000; }
    .gpa-red   { background:linear-gradient(135deg,#ef4444,#dc2626); }
    .btn-profile {
      border-radius:50px; font-weight:600; transition:.3s;
      border-color:#2563eb; color:#2563eb;
    }
    .btn-profile:hover { background:#2563eb; color:#fff; transform:scale(1.05); }
    #searchBox { max-width:400px; border-radius:30px; border:1px solid #2563eb; }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row g-0">
    <!-- Sidebar -->
    <div class="col-md-3 col-lg-2 sidebar">
      <div class="sidebar-card">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="student">
        <h4>STUDENTS</h4>
        <p>Total: <strong><?= $total ?></strong></p>

        <div class="stat-box"><i class="bi bi-star-fill"></i> Max GPA: <strong><?= $maxGPA ?></strong></div>
        <div class="stat-box"><i class="bi bi-star-half"></i> Avg GPA: <strong><?= $avgGPA ?></strong></div>
        <div class="stat-box"><i class="bi bi-star"></i> Min GPA: <strong><?= $minGPA ?></strong></div>
        <div class="stat-box"><i class="bi bi-gender-male"></i> Males: <strong><?= $maleCount ?></strong></div>
        <div class="stat-box"><i class="bi bi-gender-female"></i> Females: <strong><?= $femaleCount ?></strong></div>
      </div>
    </div>

    <!-- Main -->
    <div class="col-md-9 col-lg-10 p-4">
      <!-- Title + Search -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <h2 class="fw-bold mb-2 text-primary">📚 Students List</h2>
        <input type="search" id="searchBox" class="form-control px-3" placeholder="🔍 Search by name or email...">
      </div>

      <!-- أعلى معدل -->
      <div class="alert alert-success">
        🎉 أعلى معدل: <strong><?= $topStudent['stdName'] ?></strong> (<?= $topStudent['stdGAP'] ?>)
      </div>

      <!-- Students -->
      <div class="row g-4" id="studentsContainer">
        <?php foreach($students as $i => $s): 
          $avatar = $s['gender'] === 'F' 
            ? "https://cdn-icons-png.flaticon.com/512/2922/2922561.png"
            : "https://cdn-icons-png.flaticon.com/512/2922/2922510.png";
          $gpaClass = $s['stdGAP'] >= 90 ? 'gpa-green' : ($s['stdGAP'] >= 75 ? 'gpa-yellow' : 'gpa-red');
        ?>
        <div class="col-sm-6 col-lg-4 student-item">
          <div class="card student-card p-3 h-100">
            <div class="text-center mb-3">
              <img src="<?= $avatar ?>" class="avatar" alt="student">
              <h5 class="mt-2 text-dark"><?= strtoupper($s['stdName']) ?></h5>
              <small class="text-muted">Student #<?= $i+1 ?></small>
            </div>
            <ul class="list-unstyled flex-grow-1 text-secondary">
              <li><i class="bi bi-hash"></i> <strong>ID:</strong> <?= $s['stdNo'] ?></li>
              <li><i class="bi bi-envelope"></i> <strong>Email:</strong> 
                <a href="mailto:<?= $s['stdEmail'] ?>"><?= $s['stdEmail'] ?></a>
              </li>
              <li><i class="bi bi-award"></i> <strong>GPA:</strong> 
                <span class="gpa-badge <?= $gpaClass ?>"><?= $s['stdGAP'] ?></span>
              </li>
            </ul>
            <div class="mt-auto text-center">
              <a href="#" class="btn btn-outline-primary btn-profile px-4">
                <i class="bi bi-person-circle"></i> Profile
              </a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script>
  const searchBox = document.getElementById('searchBox');
  const items = document.querySelectorAll('.student-item');
  searchBox.addEventListener('input', () => {
    const q = searchBox.value.toLowerCase();
    items.forEach(item => {
      const text = item.innerText.toLowerCase();
      item.style.display = text.includes(q) ? '' : 'none';
    });
  });
  function toggleEmails(){
    document.querySelectorAll('.student-item a[href^="mailto"]').forEach(e=>{
      e.style.display = e.style.display === 'none' ? '' : 'inline';
    });
  }
</script>
</body>
</html>












