<?php include('db_connect.php') ?>
<!-- FullCalendar CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <b>Project & Task Deadlines</b>
        </div>
        <div class="card-body">
            <!-- Yahan Calendar aayega -->
            <div id="calendar"></div>
        </div>
    </div>
</div>

<?php
// Database se projects aur unki dates nikalna
$events = array();
$where = "";
if($_SESSION['login_type'] == 2){
    $where = " where manager_id = '{$_SESSION['login_id']}' ";
}elseif($_SESSION['login_type'] == 3){
    $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
}
$qry = $conn->query("SELECT * FROM project_list $where");
while($row = $qry->fetch_assoc()){
    // Colors based on status
    $color = '#007bff'; // Default Blue
    if($row['status'] == 4) $color = '#dc3545'; // Overdue (Red)
    if($row['status'] == 5) $color = '#28a745'; // Done (Green)
    
    $events[] = array(
        'title' => ucwords($row['name']),
        'start' => $row['start_date'],
        'end'   => date('Y-m-d', strtotime($row['end_date'] . ' +1 day')), // Calendar fix ke liye end date me 1 din add
        'color' => $color,
        'url'   => "./index.php?page=view_project&id=".$row['id']
    );
}
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            themeSystem: 'bootstrap',
            events: <?php echo json_encode($events); ?>,
            eventClick: function(info) {
                // Jab event pe click karenge toh view project pe jayega
                if (info.event.url) {
                    window.location.href = info.event.url;
                    info.jsEvent.preventDefault(); 
                }
            }
        });
        
        calendar.render();
    });
</script>