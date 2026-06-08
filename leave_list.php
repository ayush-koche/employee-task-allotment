<?php include'db_connect.php' ?>
<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <b>Leave Applications</b>
            <?php if($_SESSION['login_type'] == 3): ?>
            <div class="card-tools">
                <button class="btn btn-block btn-sm btn-default btn-flat border-primary" data-toggle="modal" data-target="#new_leave_modal"><i class="fa fa-plus"></i> Apply for Leave</button>
            </div>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered" id="list">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <?php if($_SESSION['login_type'] != 3): ?>
                        <th>Employee</th>
                        <?php endif; ?>
                        <th>Leave Type</th>
                        <th>Dates</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <?php if($_SESSION['login_type'] != 3): ?>
                        <th>Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $where = "";
                    // Employee ko sirf apni leaves dikhengi
                    if($_SESSION['login_type'] == 3) $where = " WHERE l.user_id = '{$_SESSION['login_id']}' ";
                    
                    $qry = $conn->query("SELECT l.*, concat(u.firstname,' ',u.lastname) as name FROM leave_applications l inner join users u on u.id = l.user_id $where order by unix_timestamp(l.date_created) desc");
                    while($row= $qry->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $i++ ?></td>
                        <?php if($_SESSION['login_type'] != 3): ?>
                        <td><b><?php echo ucwords($row['name']) ?></b></td>
                        <?php endif; ?>
                        <td><b><?php echo $row['leave_type'] ?></b></td>
                        <td><small><b>Start:</b> <?php echo date("M d, Y", strtotime($row['date_start'])) ?><br><b>End:</b> <?php echo date("M d, Y", strtotime($row['date_end'])) ?></small></td>
                        <td><?php echo $row['reason'] ?></td>
                        <td class="text-center">
                            <?php if($row['status'] == 0): ?>
                                <span class="badge badge-warning">Pending</span>
                            <?php elseif($row['status'] == 1): ?>
                                <span class="badge badge-success">Approved</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Rejected</span>
                            <?php endif; ?>
                        </td>
                        
                        <?php if($_SESSION['login_type'] != 3): ?>
                        <td class="text-center">
                            <?php if($row['status'] == 0): ?>
                                <button class="btn btn-sm btn-success update_leave" data-id="<?php echo $row['id'] ?>" data-status="1" title="Approve"><i class="fa fa-check"></i></button>
                                <button class="btn btn-sm btn-danger update_leave" data-id="<?php echo $row['id'] ?>" data-status="2" title="Reject"><i class="fa fa-times"></i></button>
                            <?php else: ?>
                                <span class="text-muted">Action Taken</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>   
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="new_leave_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Apply for Leave</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="manage-leave">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Leave Type</label>
                        <select name="leave_type" class="custom-select custom-select-sm" required>
                            <option value="Sick Leave">Sick Leave</option>
                            <option value="Casual Leave">Casual Leave</option>
                            <option value="Earned Leave">Earned Leave</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Start Date</label>
                            <input type="date" name="date_start" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>End Date</label>
                            <input type="date" name="date_end" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Reason for Leave</label>
                        <textarea name="reason" cols="30" rows="3" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $('#list').dataTable();
        
        // Employee Applying for Leave
        $('#manage-leave').submit(function(e){
            e.preventDefault();
            start_load();
            $.ajax({
                url:'ajax.php?action=save_leave',
                method:'POST',
                data:$(this).serialize(),
                success:function(resp){
                    if(resp == 1){
                        alert_toast("Leave application submitted successfully",'success');
                        setTimeout(function(){ location.reload() }, 1500);
                    }
                }
            })
        });

        // Admin Approving/Rejecting Leave
        $('.update_leave').click(function(){
            var id = $(this).attr('data-id');
            var status = $(this).attr('data-status');
            var msg = status == 1 ? "approve" : "reject";
            
            if(confirm("Are you sure you want to " + msg + " this leave?")){
                start_load();
                $.ajax({
                    url:'ajax.php?action=update_leave',
                    method:'POST',
                    data:{id:id, status:status},
                    success:function(resp){
                        if(resp == 1){
                            alert_toast("Leave status updated",'success');
                            setTimeout(function(){ location.reload() }, 1500);
                        }
                    }
                })
            }
        });
    })
</script>