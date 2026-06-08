<?php include'db_connect.php' ?>
<div class="col-lg-12">
    <div class="card card-outline card-success">
        <div class="card-header">
            <b>Employee Daily Attendance</b>
        </div>
        <div class="card-body">
            <table class="table table-hover table-condensed" id="list">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Employee Name</th>
                        <th>Date</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $where = "";
                    if($_SESSION['login_type'] == 2){
                        // Manager sirf apne under wale logo ka dekhega (optional)
                    }
                    $qry = $conn->query("SELECT a.*, concat(u.firstname,' ',u.lastname) as name FROM attendance a inner join users u on u.id = a.user_id order by a.date desc, a.time_in desc");
                    while($row= $qry->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $i++ ?></td>
                        <td><b><?php echo ucwords($row['name']) ?></b></td>
                        <td><b><?php echo date("F d, Y", strtotime($row['date'])) ?></b></td>
                        <td><span class="badge badge-success"><?php echo date("h:i A", strtotime($row['time_in'])) ?></span></td>
                        <td>
                            <?php if(!empty($row['time_out'])): ?>
                                <span class="badge badge-danger"><?php echo date("h:i A", strtotime($row['time_out'])) ?></span>
                            <?php else: ?>
                                <span class="badge badge-warning">Working</span>
                            <?php endif; ?>
                        </td>
                        <td>
                             <?php if(!empty($row['time_out'])): ?>
                                <span class="badge badge-primary">Present</span>
                            <?php else: ?>
                                <span class="badge badge-info">Active Now</span>
                            <?php endif; ?>
                        </td>
                    </tr>   
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('#list').dataTable();
    })
</script>