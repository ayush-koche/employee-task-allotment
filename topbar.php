<nav class="main-header navbar navbar-expand navbar-primary navbar-dark ">
    <ul class="navbar-nav">
      <?php if(isset($_SESSION['login_id'])): ?>
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <!-- ================= DARK MODE BUTTON ================= -->
      <li class="nav-item">
        <a class="nav-link" id="darkModeToggle" href="#" role="button" style="color: white;">
          <i class="fas fa-moon"></i>
        </a>
      </li>
      <!-- ==================================================== -->
    <?php endif; ?>
      <li>
        <a class="nav-link text-white"  href="./" role="button"> <large><b>Employee Task Allotment</b></large></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <!-- ================= ATTENDANCE SYSTEM ================= -->
      <?php
        $today = date('Y-m-d');
        $att = $conn->query("SELECT * FROM attendance where user_id = '{$_SESSION['login_id']}' and date = '$today' ");
        $att_status = 0; // 0=Not Timed In, 1=Timed In, 2=Timed Out
        if($att->num_rows > 0){
            $att_row = $att->fetch_array();
            if(empty($att_row['time_out']) || $att_row['time_out'] == '00:00:00'){
                $att_status = 1;
            }else{
                $att_status = 2;
            }
        }
      ?>
      <li class="nav-item">
        <?php if($att_status == 0): ?>
          <button class="btn btn-sm btn-success mt-1 mr-3 att-btn" data-type="1"><i class="fa fa-sign-in-alt"></i> Time In</button>
        <?php elseif($att_status == 1): ?>
          <button class="btn btn-sm btn-danger mt-1 mr-3 att-btn" data-type="2"><i class="fa fa-sign-out-alt"></i> Time Out</button>
        <?php else: ?>
          <button class="btn btn-sm btn-secondary mt-1 mr-3" disabled><i class="fa fa-check"></i> Shift Ended</button>
        <?php endif; ?>
      </li>
      <!-- ======================================================= -->
      
      <!-- ================= NOTIFICATION SYSTEM START ================= -->
      <?php
        // Notification Logic: Fetch unread productivity updates
        $notif_where = "";
        if($_SESSION['login_type'] == 2){ // Manager
          $notif_where = " AND p.project_id IN (SELECT id FROM project_list WHERE manager_id = '{$_SESSION['login_id']}') ";
        }elseif($_SESSION['login_type'] == 3){ // Employee
          $notif_where = " AND p.project_id IN (SELECT id FROM project_list WHERE concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%') ";
        }
        
        // Pata lagao kitni nayi entries aayi hain jo is user ne nahi ki
        $notif_query = $conn->query("SELECT p.*, pr.name as pname FROM user_productivity p INNER JOIN project_list pr ON pr.id = p.project_id WHERE p.is_read = 0 AND p.user_id != '{$_SESSION['login_id']}' $notif_where ORDER BY unix_timestamp(p.date_created) DESC");
        $notif_count = $notif_query->num_rows;
      ?>
      
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#" style="color: white; position: relative;">
          <i class="far fa-bell"></i>
          <?php if($notif_count > 0): ?>
          <!-- Badge for Notification Count -->
          <span class="badge badge-warning navbar-badge" style="font-size: 0.6rem; top: 5px; right: 5px; position: absolute; border-radius: 50%; padding: 2px 5px;"><?php echo $notif_count; ?></span>
          <?php endif; ?>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="min-width: 280px;">
          <span class="dropdown-item dropdown-header bg-light"><b><?php echo $notif_count; ?> New Notifications</b></span>
          <div class="dropdown-divider"></div>
          
          <?php 
          if($notif_count > 0):
              $count = 0;
              while($n_row = $notif_query->fetch_assoc()): 
                $count++;
                if($count > 5) break; // Dropdown me sirf latest 5 dikhayenge
          ?>
          <a href="index.php?page=view_project&id=<?php echo $n_row['project_id']; ?>" class="dropdown-item" style="white-space: normal;">
            <i class="fas fa-tasks mr-2 text-primary"></i> 
            <span class="text-sm">Update in <b><?php echo ucwords($n_row['pname']); ?></b></span>
            <br>
            <span class="text-muted text-xs float-right"><i class="far fa-clock"></i> <?php echo date("h:i A",strtotime($n_row['date_created'])) ?></span>
            <div class="clearfix"></div>
          </a>
          <div class="dropdown-divider"></div>
          <?php 
              endwhile; 
          else:
          ?>
          <a href="#" class="dropdown-item text-center text-muted text-sm">No new notifications</a>
          <?php endif; ?>
        </div>
      </li>
      <!-- ================= NOTIFICATION SYSTEM END ================= -->

      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
     <li class="nav-item dropdown">
            <a class="nav-link"  data-toggle="dropdown" aria-expanded="true" href="javascript:void(0)">
              <span>
                <div class="d-felx badge-pill">
                  <span class="fa fa-user mr-2"></span>
                  <span><b><?php echo ucwords($_SESSION['login_firstname']) ?></b></span>
                  <span class="fa fa-angle-down ml-2"></span>
                </div>
              </span>
            </a>
            <div class="dropdown-menu" aria-labelledby="account_settings" style="left: -2.5em;">
              <a class="dropdown-item" href="javascript:void(0)" id="manage_account"><i class="fa fa-cog"></i> Manage Account</a>
              <a class="dropdown-item" href="ajax.php?action=logout"><i class="fa fa-power-off"></i> Logout</a>
            </div>
      </li>
    </ul>
  </nav>
  <script>
     $('#manage_account').click(function(){
        uni_modal('Manage Account','manage_user.php?id=<?php echo $_SESSION['login_id'] ?>')
      })
      
  </script>
  <!-- ================= CUSTOM DARK MODE STYLE & SCRIPT ================= -->
<style>
    /* Dark Mode Theme Custom CSS */
    body.dark-mode {
        background-color: #343a40 !important;
        color: #ffffff !important;
    }
    body.dark-mode .content-wrapper, body.dark-mode .main-footer {
        background-color: #343a40 !important;
        color: #ffffff !important;
    }
    body.dark-mode .card, body.dark-mode .info-box, body.dark-mode .small-box {
        background-color: #454d55 !important;
        color: #ffffff !important;
    }
    body.dark-mode table, body.dark-mode .table {
        color: #ffffff !important;
    }
    body.dark-mode .table-hover tbody tr:hover {
        color: #ffffff;
        background-color: rgba(255,255,255,.075) !important;
    }
    body.dark-mode .card-header {
        border-bottom-color: #56606a !important;
    }
    body.dark-mode .main-header.navbar-primary {
        background-color: #1a2226 !important; /* Navbar ko thoda dark kiya */
        border-bottom-color: #343a40 !important;
    }
    body.dark-mode .dropdown-menu {
        background-color: #343a40 !important;
        color: #ffffff !important;
        border-color: #56606a !important;
    }
    body.dark-mode .dropdown-item {
        color: #ffffff !important;
    }
    body.dark-mode .dropdown-item:hover {
        background-color: #454d55 !important;
    }
</style>

<!-- EKDUM SAHI AUR CLEAN SCRIPT TAG -->
<script>
    $(document).ready(function(){
        // Check if user already selected dark mode
        if(localStorage.getItem('dark-mode') == 'true'){
            $('body').addClass('dark-mode');
            $('#darkModeToggle i').removeClass('fa-moon').addClass('fa-sun');
        }

        // Toggle Dark Mode on Click
        $('#darkModeToggle').click(function(e){
            e.preventDefault();
            $('body').toggleClass('dark-mode');
            
            if($('body').hasClass('dark-mode')){
                localStorage.setItem('dark-mode', 'true');
                $('#darkModeToggle i').removeClass('fa-moon').addClass('fa-sun');
            } else {
                localStorage.setItem('dark-mode', 'false');
                $('#darkModeToggle i').removeClass('fa-sun').addClass('fa-moon');
            }
        });
        
        // Manage Account Modal Popup - YAHAN THODA BADLAV HAI
        $('#manage_account').click(function(e){
            e.preventDefault(); // Default behaviour roko
            // Modal kholne ka code
            uni_modal('Manage Account', 'manage_user.php?id=<?php echo $_SESSION['login_id'] ?>');
            
            // Jabarjasti loading band karne ka hack (agar AJAX phas jaye)
            setTimeout(function() {
                end_load(); 
            }, 1000); // 1 second baad loading hide ho jayegi
        });
    });
    // Attendance Logic
        $('.att-btn').click(function(){
            start_load()
            $.ajax({
                url:'ajax.php?action=save_attendance',
                method:'POST',
                data:{type:$(this).attr('data-type')},
                success:function(resp){
                    if(resp == 1){
                        alert_toast("Attendance saved successfully", 'success');
                        setTimeout(function(){ location.reload() }, 1000);
                    }else if(resp == 2){
                        alert_toast("Already timed in today", 'warning');
                        end_load();
                    }
                }
            })
        });
</script>