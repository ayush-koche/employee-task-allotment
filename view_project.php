<?php
include 'db_connect.php';
// MARK AS SEEN LOGIC
$conn->query("UPDATE user_productivity SET is_read = 1 WHERE project_id = {$_GET['id']} AND user_id != '{$_SESSION['login_id']}'");
$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
$qry = $conn->query("SELECT * FROM project_list where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
    $$k = $v;
}
$tprog = $conn->query("SELECT * FROM task_list where project_id = {$id}")->num_rows;
$cprog = $conn->query("SELECT * FROM task_list where project_id = {$id} and status = 3")->num_rows;
$prog = $tprog > 0 ? ($cprog/$tprog) * 100 : 0;
$prog = $prog > 0 ?  number_format($prog,2) : $prog;
$prod = $conn->query("SELECT * FROM user_productivity where project_id = {$id}")->num_rows;

// SMART AUTOMATIC STATUS LOGIC
if($status != 3) {
    if($tprog > 0 && $tprog == $cprog) {
        $status = 5; 
    } elseif(strtotime(date('Y-m-d')) > strtotime($end_date)) {
        $status = 4; 
    } elseif($prod > 0 || $cprog > 0) {
        $status = 2; 
    } elseif(strtotime(date('Y-m-d')) >= strtotime($start_date)) {
        $status = 1; 
    } else {
        $status = 0; 
    }
    $conn->query("UPDATE project_list SET status = {$status} WHERE id = {$id}");
}

$manager = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users where id = $manager_id");
$manager = $manager->num_rows > 0 ? $manager->fetch_array() : array();
?>
<div class="col-lg-12">
    <div class="row">
        <div class="col-md-12">
            <div class="callout callout-info">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <dl>
                                <dt><b class="border-bottom border-primary">Project Name</b></dt>
                                <dd><?php echo ucwords($name) ?></dd>
                                <dt><b class="border-bottom border-primary">Description</b></dt>
                                <dd><?php echo html_entity_decode($description) ?></dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl>
                                <dt><b class="border-bottom border-primary">Start Date</b></dt>
                                <dd><?php echo date("F d, Y",strtotime($start_date)) ?></dd>
                            </dl>
                            <dl>
                                <dt><b class="border-bottom border-primary">End Date</b></dt>
                                <dd><?php echo date("F d, Y",strtotime($end_date)) ?></dd>
                            </dl>
                            <dl>
                                <dt><b class="border-bottom border-primary">Status</b></dt>
                                <dd>
                                    <?php
                                      if($stat[$status] =='Pending'){
                                        echo "<span class='badge badge-secondary'>{$stat[$status]}</span>";
                                      }elseif($stat[$status] =='Started'){
                                        echo "<span class='badge badge-primary'>{$stat[$status]}</span>";
                                      }elseif($stat[$status] =='On-Progress'){
                                        echo "<span class='badge badge-info'>{$stat[$status]}</span>";
                                      }elseif($stat[$status] =='On-Hold'){
                                        echo "<span class='badge badge-warning'>{$stat[$status]}</span>";
                                      }elseif($stat[$status] =='Over Due'){
                                        echo "<span class='badge badge-danger'>{$stat[$status]}</span>";
                                      }elseif($stat[$status] =='Done'){
                                        echo "<span class='badge badge-success'>{$stat[$status]}</span>";
                                      }
                                    ?>
                                </dd>
                            </dl>
                            <dl>
                                <dt><b class="border-bottom border-primary">Project Manager</b></dt>
                                <dd>
                                    <?php if(isset($manager['id'])) : ?>
                                    <div class="d-flex align-items-center mt-1">
                                        <img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $manager['avatar'] ?>" alt="Avatar">
                                        <b><?php echo ucwords($manager['name']) ?></b>
                                    </div>
                                    <?php else: ?>
                                        <small><i>Manager Deleted from Database</i></small>
                                    <?php endif; ?>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <span><b>Team Member/s:</b></span>
                </div>
                <div class="card-body">
                    <ul class="users-list clearfix">
                        <?php 
                        if(!empty($user_ids)):
                            $members = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users where id in ($user_ids) order by concat(firstname,' ',lastname) asc");
                            while($row=$members->fetch_assoc()):
                        ?>
                                <li>
                                    <img src="assets/uploads/<?php echo $row['avatar'] ?>" alt="User Image">
                                    <a class="users-list-name" href="javascript:void(0)"><?php echo ucwords($row['name']) ?></a>
                                    </li>
                        <?php 
                            endwhile;
                        endif;
                        ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <span><b>Task List:</b></span>
                    <?php if($_SESSION['login_type'] != 3): ?>
                    <div class="card-tools">
                        <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="new_task"><i class="fa fa-plus"></i> New Task</button>
                    </div>
                <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                    <table class="table table-condensed m-0 table-hover">
                        <colgroup>
                            <col width="5%">
                            <col width="20%">
                            <col width="15%">
                            <col width="20%">
                            <col width="10%">
                            <col width="15%">
                            <col width="15%">
                        </colgroup>
                        <thead>
                            <th>#</th>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Description</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            $tasks = $conn->query("SELECT t.*, concat(u.firstname,' ',u.lastname) as assigned_name FROM task_list t LEFT JOIN users u ON t.assigned_to = u.id WHERE t.project_id = {$id} ORDER BY t.task ASC");
                            while($row=$tasks->fetch_assoc()):
                                $trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
                                unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
                                $desc = strtr(html_entity_decode($row['description']),$trans);
                                $desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++ ?></td>
                                    <td class=""><b><?php echo ucwords($row['task']) ?></b></td>
                                    
                                    <td class=""><b><?php echo !empty($row['assigned_name']) ? ucwords($row['assigned_name']) : '<i class="text-muted">Unassigned</i>' ?></b></td>
                                    
                                    <td class=""><p class="truncate"><?php echo strip_tags($desc) ?></p></td>
                                    
                                    <td class="text-center">
                                        <?php 
                                        if($row['priority'] == 1){
                                            echo "<span class='badge badge-success'>Low</span>";
                                        }elseif($row['priority'] == 2){
                                            echo "<span class='badge badge-warning'>Medium</span>";
                                        }elseif($row['priority'] == 3){
                                            echo "<span class='badge badge-danger'>High</span>";
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <?php 
                                        if($row['status'] == 1){
                                            echo "<span class='badge badge-secondary'>Pending</span>";
                                        }elseif($row['status'] == 2){
                                            echo "<span class='badge badge-primary'>On-Progress</span>";
                                        }elseif($row['status'] == 3){
                                            echo "<span class='badge badge-success'>Done</span>";
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                                          Action
                                        </button>
                                        <div class="dropdown-menu" style="">
                                          <a class="dropdown-item view_task" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"  data-task="<?php echo $row['task'] ?>">View</a>
                                          <div class="dropdown-divider"></div>
                                          <?php if($_SESSION['login_type'] != 3): ?>
                                          <a class="dropdown-item edit_task" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"  data-task="<?php echo $row['task'] ?>">Edit</a>
                                          <div class="dropdown-divider"></div>
                                          <a class="dropdown-item delete_task" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
                                      <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                            endwhile;
                            ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= NAYA LAYOUT: PROGRESS + CHAT ================= -->
    <div class="row">
        <!-- LEFT SIDE: Activity Feed -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <b>Members Progress/Activity</b>
                    <div class="card-tools">
                        <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="new_productivity"><i class="fa fa-plus"></i> New Productivity</button>
                    </div>
                </div>
                <div class="card-body">
                    <?php 
                    $progress = $conn->query("SELECT p.*,concat(u.firstname,' ',u.lastname) as uname,u.avatar,t.task FROM user_productivity p inner join users u on u.id = p.user_id inner join task_list t on t.id = p.task_id where p.project_id = $id order by unix_timestamp(p.date_created) desc ");
                    while($row = $progress->fetch_assoc()):
                    ?>
                        <div class="post">
                              <div class="user-block">
                                <?php if($_SESSION['login_id'] == $row['user_id'] || $_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
                                <span class="btn-group dropleft float-right">
                                  <span class="btndropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor: pointer;">
                                    <i class="fa fa-ellipsis-v"></i>
                                  </span>
                                  <div class="dropdown-menu">
                                    <a class="dropdown-item manage_progress" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"  data-task="<?php echo $row['task'] ?>">Edit</a>
                                    <div class="dropdown-divider"></div>
                                     <a class="dropdown-item delete_progress" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
                                  </div>
                                </span>
                                <?php endif; ?>
                                <img class="img-circle img-bordered-sm" src="assets/uploads/<?php echo $row['avatar'] ?>" alt="user image">
                                <span class="username">
                                  <a href="#"><?php echo ucwords($row['uname']) ?> [ <?php echo ucwords($row['task']) ?> ]</a>
                                </span>
                                <span class="description">
                                    <span class="fa fa-calendar-day"></span>
                                    <span><b><?php echo date('M d, Y',strtotime($row['date'])) ?></b></span>
                                    <span class="fa fa-user-clock"></span>
                                    <span>Start: <b><?php echo date('h:i A',strtotime($row['date'].' '.$row['start_time'])) ?></b></span>
                                    <span> | </span>
                                    <span>End: <b><?php echo date('h:i A',strtotime($row['date'].' '.$row['end_time'])) ?></b></span>
                                    
                                    <span class="badge badge-info ml-2" style="font-size:12px; padding:4px 8px;"><?php echo number_format($row['time_rendered'], 2) ?> Hours</span>
                                </span>
                              </div>
                              <div style="padding-top: 10px;">
                               <?php echo html_entity_decode($row['comment']) ?>
                              </div>
                              <?php if(isset($row['file_attachment']) && !empty($row['file_attachment'])): ?>
                              <div class="mt-3">
                                  <a href="assets/uploads/<?php echo $row['file_attachment'] ?>" target="_blank" class="btn btn-sm btn-outline-primary" download>
                                      <i class="fas fa-paperclip"></i> Download Attachment
                                  </a>
                              </div>
                              <?php endif; ?>
                        </div>
                        <div class="post clearfix"></div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE: Project Chat Box -->
        <div class="col-md-4">
            <div class="card direct-chat direct-chat-primary card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title"><b>Project Team Chat</b></h3>
              </div>
              <div class="card-body">
                <!-- Chat messages aayenge yahan -->
                <div class="direct-chat-messages" id="chat-box" style="height: 400px;">
                  <!-- Messages loaded via AJAX -->
                </div>
              </div>
              <div class="card-footer">
                <form action="#" id="chat-form">
                  <div class="input-group">
                    <input type="hidden" name="project_id" value="<?php echo $id ?>">
                    <input type="text" name="message" placeholder="Type Message ..." class="form-control" required autocomplete="off">
                    <span class="input-group-append">
                      <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i></button>
                    </span>
                  </div>
                </form>
              </div>
            </div>
        </div>
    </div>
</div>
<!-- ================= END LAYOUT ================= -->

<style>
    .users-list>li img {
        border-radius: 50%;
        height: 67px;
        width: 67px;
        object-fit: cover;
    }
    .users-list>li {
        width: 33.33% !important
    }
    .truncate {
        -webkit-line-clamp:1 !important;
    }
</style>
<script>
    // ================= REAL TIME CHAT SCRIPT =================
    function load_chat(){
        $.ajax({
            url: 'ajax.php?action=load_chat',
            method: 'POST',
            data: {project_id: <?php echo $id ?>},
            dataType: 'json',
            success:function(resp){
                if(resp){
                    var html = '';
                    resp.forEach(function(chat){
                        if(chat.is_me == 1){
                            html += '<div class="direct-chat-msg right">';
                            html += '<div class="direct-chat-infos clearfix"><span class="direct-chat-name float-right">You</span><span class="direct-chat-timestamp float-left">'+chat.date_created+'</span></div>';
                            html += '<img class="direct-chat-img" src="assets/uploads/'+chat.avatar+'" alt="message user image">';
                            html += '<div class="direct-chat-text bg-primary text-white border-primary">'+chat.message+'</div>';
                            html += '</div>';
                        }else{
                            html += '<div class="direct-chat-msg">';
                            html += '<div class="direct-chat-infos clearfix"><span class="direct-chat-name float-left">'+chat.uname+'</span><span class="direct-chat-timestamp float-right">'+chat.date_created+'</span></div>';
                            html += '<img class="direct-chat-img" src="assets/uploads/'+chat.avatar+'" alt="message user image">';
                            html += '<div class="direct-chat-text">'+chat.message+'</div>';
                            html += '</div>';
                        }
                    });
                    
                    var chatBox = $('#chat-box');
                    var isScrolledToBottom = chatBox[0].scrollHeight - chatBox[0].clientHeight <= chatBox[0].scrollTop + 20;
                    
                    chatBox.html(html);
                    
                    if(isScrolledToBottom) {
                        chatBox.scrollTop(chatBox[0].scrollHeight);
                    }
                }
            }
        })
    }

    $(document).ready(function(){
        // Load chat instantly and then every 3 seconds (Real-Time Illusion)
        load_chat();
        setInterval(load_chat, 3000); 

        // Send Message
        $('#chat-form').submit(function(e){
            e.preventDefault();
            var form = $(this);
            
            $.ajax({
                url:'ajax.php?action=save_chat',
                method:'POST',
                data: form.serialize(), // Pehle data safely bhej do
                success:function(resp){
                    if(resp == 1){
                        form.find('input[name="message"]').val(''); // Save hone ke baad text box khali karo
                        load_chat();
                        setTimeout(function() {
                            $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                        }, 200);
                    }
                }
            });
        });
    });
    // =========================================================

    $('#new_task').click(function(){
        uni_modal("New Task For <?php echo ucwords($name) ?>","manage_task.php?pid=<?php echo $id ?>","mid-large")
    })
    $('.edit_task').click(function(){
        uni_modal("Edit Task: "+$(this).attr('data-task'),"manage_task.php?pid=<?php echo $id ?>&id="+$(this).attr('data-id'),"mid-large")
    })
    $('.view_task').click(function(){
        uni_modal("Task Details","view_task.php?id="+$(this).attr('data-id'),"mid-large")
    })
    
    $('.delete_task').click(function(){
        _conf("Are you sure to delete this task?","delete_task",[$(this).attr('data-id')])
    })

    $('#new_productivity').click(function(){
        uni_modal("<i class='fa fa-plus'></i> New Progress","manage_progress.php?pid=<?php echo $id ?>",'large')
    })
    $('.manage_progress').click(function(){
        uni_modal("<i class='fa fa-edit'></i> Edit Progress","manage_progress.php?pid=<?php echo $id ?>&id="+$(this).attr('data-id'),'large')
    })
    $('.delete_progress').click(function(){
        _conf("Are you sure to delete this progress?","delete_progress",[$(this).attr('data-id')])
    })

    function delete_task($id){
        start_load()
        $.ajax({
            url:'ajax.php?action=delete_task',
            method:'POST',
            data:{id:$id},
            success:function(resp){
                if(resp==1){
                    alert_toast("Task successfully deleted",'success')
                    setTimeout(function(){
                        location.reload()
                    },1500)
                }
            }
        })
    }

    function delete_progress($id){
        start_load()
        $.ajax({
            url:'ajax.php?action=delete_progress',
            method:'POST',
            data:{id:$id},
            success:function(resp){
                if(resp==1){
                    alert_toast("Data successfully deleted",'success')
                    setTimeout(function(){
                        location.reload()
                    },1500)
                }
            }
        })
    }
</script>