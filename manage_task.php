<?php 
include 'db_connect.php';
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM task_list where id = ".$_GET['id'])->fetch_array();
    foreach($qry as $k => $v){
        $$k = $v;
    }
}
// Project me assigned employees ka data nikal rahe hain
$project = $conn->query("SELECT user_ids FROM project_list where id = '{$_GET['pid']}'")->fetch_array();
$user_ids = $project['user_ids'];
?>
<div class="container-fluid">
    <form action="" id="manage-task">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        <input type="hidden" name="project_id" value="<?php echo isset($_GET['pid']) ? $_GET['pid'] : '' ?>">
        
        <div class="form-group">
            <label for="">Task Name</label>
            <input type="text" class="form-control form-control-sm" name="task" value="<?php echo isset($task) ? $task : '' ?>" required>
        </div>

        <div class="form-group">
            <label for="">Assign To Employee</label>
            <select name="assigned_to" class="custom-select custom-select-sm" required>
                <option value="0" disabled <?php echo !isset($assigned_to) ? "selected" : '' ?>>Select Team Member</option>
                <?php 
                if(!empty($user_ids)){
                    $employees = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users where id in ($user_ids) order by concat(firstname,' ',lastname) asc");
                    while($row=$employees->fetch_assoc()):
                ?>
                <option value="<?php echo $row['id'] ?>" <?php echo isset($assigned_to) && $assigned_to == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['name']) ?></option>
                <?php 
                    endwhile; 
                } 
                ?>
            </select>
        </div>

        <!-- ================= NAYA PRIORITY DROPDOWN ================= -->
        <div class="form-group">
            <label for="">Priority</label>
            <select name="priority" id="priority" class="custom-select custom-select-sm">
                <option value="1" <?php echo isset($priority) && $priority == 1 ? 'selected' : '' ?>>Low</option>
                <option value="2" <?php echo isset($priority) && $priority == 2 ? 'selected' : (!isset($priority) ? 'selected' : '') ?>>Medium</option>
                <option value="3" <?php echo isset($priority) && $priority == 3 ? 'selected' : '' ?>>High</option>
            </select>
        </div>
        <!-- ========================================================= -->

        <div class="form-group">
            <label for="">Description</label>
            <textarea name="description" id="" cols="30" rows="10" class="summernote form-control">
                <?php echo isset($description) ? $description : '' ?>
            </textarea>
        </div>
        <div class="form-group">
            <label for="">Status</label>
            <select name="status" id="status" class="custom-select custom-select-sm">
                <option value="1" <?php echo isset($status) && $status == 1 ? 'selected' : '' ?>>Pending</option>
                <option value="2" <?php echo isset($status) && $status == 2 ? 'selected' : '' ?>>On-Progress</option>
                <option value="3" <?php echo isset($status) && $status == 3 ? 'selected' : '' ?>>Done</option>
            </select>
        </div>
    </form>
</div>

<script>
    $(document).ready(function(){
    $('.summernote').summernote({
        height: 200,
        toolbar: [
            [ 'style', [ 'style' ] ],
            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
            [ 'fontname', [ 'fontname' ] ],
            [ 'fontsize', [ 'fontsize' ] ],
            [ 'color', [ 'color' ] ],
            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
            [ 'table', [ 'table' ] ],
            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
        ]
    })
     })
    
    $('#manage-task').submit(function(e){
        e.preventDefault()
        start_load()
        $.ajax({
            url:'ajax.php?action=save_task',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
                if(resp == 1){
                    alert_toast('Data successfully saved',"success");
                    setTimeout(function(){
                        location.reload()
                    },1500)
                }
            }
        })
    })
</script>