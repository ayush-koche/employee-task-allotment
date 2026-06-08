<?php include 'db_connect.php' ?>
<style>
  /* Print me Colors aur Design ko maintain rakhne ke liye CSS */
  @media print {
    .badge { 
        -webkit-print-color-adjust: exact !important; 
        print-color-adjust: exact !important; 
    }
    .progress-bar { 
        -webkit-print-color-adjust: exact !important; 
        print-color-adjust: exact !important; 
    }
    .bg-green { background-color: #28a745 !important; }
    .badge-success { background-color: #28a745 !important; color: white !important;}
    .badge-primary { background-color: #007bff !important; color: white !important;}
    .badge-info { background-color: #17a2b8 !important; color: white !important;}
    .badge-warning { background-color: #ffc107 !important; color: black !important;}
    .badge-danger { background-color: #dc3545 !important; color: white !important;}
    .badge-secondary { background-color: #6c757d !important; color: white !important;}
    
    /* Print karte time filter box ko chupane ke liye */
    #filter-card { display: none !important; }
  }
</style>

<?php
    // Get filter values from URL
    $status = isset($_GET['status']) ? $_GET['status'] : 'all';
    $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : 'all';
?>

<!-- ================= NAYA FILTER SECTION ================= -->
<div class="col-md-12 mb-3" id="filter-card">
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-body py-2">
            <form id="filter-report">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <label for="" class="control-label">Project Status</label>
                            <select name="status" class="custom-select custom-select-sm">
                                <option value="all" <?php echo $status == 'all' ? 'selected' : '' ?>>All Status</option>
                                <option value="0" <?php echo $status == '0' ? 'selected' : '' ?>>Pending</option>
                                <option value="1" <?php echo $status == '1' ? 'selected' : '' ?>>Started</option>
                                <option value="2" <?php echo $status == '2' ? 'selected' : '' ?>>On-Progress</option>
                                <option value="3" <?php echo $status == '3' ? 'selected' : '' ?>>On-Hold</option>
                                <option value="4" <?php echo $status == '4' ? 'selected' : '' ?>>Over Due</option>
                                <option value="5" <?php echo $status == '5' ? 'selected' : '' ?>>Done</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <label for="" class="control-label">Manager / Employee</label>
                            <select name="user_id" class="custom-select custom-select-sm select2">
                                <option value="all" <?php echo $user_id == 'all' ? 'selected' : '' ?>>Overall (All Users)</option>
                                <?php 
                                // Users list dropdown ke liye
                                $users = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users order by concat(firstname,' ',lastname) asc");
                                while($row=$users->fetch_assoc()):
                                ?>
                                <option value="<?php echo $row['id'] ?>" <?php echo $user_id == $row['id'] ? 'selected' : '' ?>><?php echo ucwords($row['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-sm btn-primary mt-4"><i class="fa fa-filter"></i> Filter Report</button>
                        <a href="index.php?page=reports" class="btn btn-sm btn-secondary mt-4"><i class="fa fa-sync"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ========================================================= -->

<div class="col-md-12">
    <div class="card card-outline card-success">
        <div class="card-header">
            <b>Project Progress Report</b>
            <div class="card-tools">
                <button class="btn btn-flat btn-sm bg-gradient-success btn-success" id="print"><i class="fa fa-print"></i> Print Report</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" id="printable">
                <table class="table m-0 table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Project</th>
                            <th>Task</th>
                            <th>Completed Task</th>
                            <th>Work Duration</th>
                            <th>Progress</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $i = 1;
                    $stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                    
                    // Filter Logic for Database
                    $where = " WHERE 1=1 ";
                    if($_SESSION['login_type'] == 2){
                        $where .= " AND manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_type'] == 3){
                        $where .= " AND concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    }
                    
                    // User Filter Logic
                    if($user_id != 'all'){
                        $where .= " AND (manager_id = '$user_id' OR concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[$user_id]%') ";
                    }
                    
                    $qry = $conn->query("SELECT * FROM project_list $where order by name asc");
                    $has_data = false;

                    while($row= $qry->fetch_assoc()):
                        $tprog = $conn->query("SELECT * FROM task_list where project_id = {$row['id']}")->num_rows;
                        $cprog = $conn->query("SELECT * FROM task_list where project_id = {$row['id']} and status = 3")->num_rows;
                        $prog = $tprog > 0 ? ($cprog/$tprog) * 100 : 0;
                        $prog = $prog > 0 ?  number_format($prog,2) : $prog;
                        
                        $prod = $conn->query("SELECT * FROM user_productivity where project_id = {$row['id']}")->num_rows;
                        
                        $dur_query = $conn->query("SELECT sum(time_rendered) as duration FROM user_productivity where project_id = {$row['id']}");
                        $dur = $dur_query->num_rows > 0 ? $dur_query->fetch_assoc()['duration'] : 0;
                        $dur = $dur !== null ? $dur : 0;
                        
                        // Smart Status Update
                        if($row['status'] != 3) {
                            if($tprog > 0 && $tprog == $cprog) {
                                $row['status'] = 5; 
                            } elseif(strtotime(date('Y-m-d')) > strtotime($row['end_date'])) {
                                $row['status'] = 4; 
                            } elseif($prod > 0 || $cprog > 0) {
                                $row['status'] = 2; 
                            } elseif(strtotime(date('Y-m-d')) >= strtotime($row['start_date'])) {
                                $row['status'] = 1; 
                            } else {
                                $row['status'] = 0; 
                            }
                            $conn->query("UPDATE project_list SET status = {$row['status']} WHERE id = {$row['id']}");
                        }

                        // Status Filter check karne ke liye logic (Jo table me dikhega)
                        if($status != 'all' && $row['status'] != $status) {
                            continue; // Agar filter match nahi karta toh is row ko chhod do
                        }
                        
                        $has_data = true;
                    ?>
                        <tr>
                            <td><?php echo $i++ ?></td>
                            <td>
                                <a><?php echo ucwords($row['name']) ?></a><br>
                                <small>Due: <?php echo date("Y-m-d",strtotime($row['end_date'])) ?></small>
                            </td>
                            <td class="text-center"><?php echo number_format($tprog) ?></td>
                            <td class="text-center"><?php echo number_format($cprog) ?></td>
                            <td class="text-center"><?php echo number_format($dur).' Hr/s.' ?></td>
                            <td class="project_progress">
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-green" role="progressbar" aria-valuenow="<?php echo $prog ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $prog ?>%"></div>
                                </div>
                                <small><?php echo $prog ?>% Complete</small>
                            </td>
                            <td class="project-state text-center">
                                <?php
                                if($stat[$row['status']] =='Pending'){
                                    echo "<span class='badge badge-secondary'>{$stat[$row['status']]}</span>";
                                }elseif($stat[$row['status']] =='Started'){
                                    echo "<span class='badge badge-primary'>{$stat[$row['status']]}</span>";
                                }elseif($stat[$row['status']] =='On-Progress'){
                                    echo "<span class='badge badge-info'>{$stat[$row['status']]}</span>";
                                }elseif($stat[$row['status']] =='On-Hold'){
                                    echo "<span class='badge badge-warning'>{$stat[$row['status']]}</span>";
                                }elseif($stat[$row['status']] =='Over Due'){
                                    echo "<span class='badge badge-danger'>{$stat[$row['status']]}</span>";
                                }elseif($stat[$row['status']] =='Done'){
                                    echo "<span class='badge badge-success'>{$stat[$row['status']]}</span>";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    
                    <?php if(!$has_data): ?>
                        <tr>
                            <td colspan="7" class="text-center"><b>No data available for the selected filters.</b></td>
                        </tr>
                    <?php endif; ?>
                    </tbody>  
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Isse code tabhi chalega jab poora page load ho chuka hoga
    $(document).ready(function(){
        
        // URL me filter daalne ke liye
        $('#filter-report').submit(function(e){
            e.preventDefault();
            location.href = 'index.php?page=reports&' + $(this).serialize();
        });

        // Select2 Dropdown ko safely load karne ke liye
        if($('.select2').length > 0){
            $('.select2').select2({ width: '100%' });
        }

        // Print logic
        $('#print').click(function(){
            start_load(); // Loading animation start
            
            var _h = $('head').clone();
            var _p = $('#printable').clone();
            
            // Print me filter ki detail dikhane ke liye
            var status_txt = $('select[name="status"] option:selected').text();
            var user_txt = $('select[name="user_id"] option:selected').text();
            
            var _d = "<h2 class='text-center'><b>Employee Task Allotment System</b></h2>";
            _d += "<h4 class='text-center'>Project Progress Report</h4>";
            _d += "<p class='text-center'><b>As of:</b> <?php echo date("F d, Y") ?></p>";
            _d += "<p class='text-center' style='font-size:14px; margin-bottom:20px;'><b>Filtered By:</b> [User: " + user_txt + "] | [Status: " + status_txt + "]</p><hr>";

            // Naya tab open karne ki koshish
            var nw = window.open("","_blank","width=900,height=700");
            
            // Agar Popup blocker ne naya tab block nahi kiya hai:
            if(nw){
                nw.document.write('<html><head>' + _h.html() + '</head><body style="padding:20px;">' + _d + _p[0].outerHTML + '</body></html>');
                nw.document.close();
                
                setTimeout(function(){
                  nw.print();
                  setTimeout(function(){
                    nw.close();
                    end_load(); // Loading animation end
                  }, 500);
                }, 800); 
            } else {
                // Agar popup block ho gaya hai toh error dikhao
                alert("Bhai, tumhare browser ne Popup block kar diya hai. URL bar me right side se Popups ko ALLOW karo!");
                end_load();
            }
        });
    });
</script>