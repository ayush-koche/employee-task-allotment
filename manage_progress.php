<?php 
include 'db_connect.php';
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM user_productivity where id = ".$_GET['id'])->fetch_array();
    foreach($qry as $k => $v){
        $$k = $v;
    }
}
?>
<div class="container-fluid">
    <form action="" id="manage-progress" enctype="multipart/form-data"> <!-- enctype zaroori hai file upload ke liye -->
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        <input type="hidden" name="project_id" value="<?php echo isset($_GET['pid']) ? $_GET['pid'] : '' ?>">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-md-5">
                    <?php if(!isset($_GET['tid'])): ?>
                     <div class="form-group">
                      <label for="" class="control-label">Task</label>
                      <select class="form-control form-control-sm select2" name="task_id" required>
                        <option></option>
                        <?php 
                        $tasks = $conn->query("SELECT * FROM task_list where project_id = {$_GET['pid']} order by task asc ");
                        while($row= $tasks->fetch_assoc()):
                        ?>
                        <option value="<?php echo $row['id'] ?>" <?php echo isset($task_id) && $task_id == $row['id'] ? "selected" : '' ?>><?php echo ucwords($row['task']) ?></option>
                        <?php endwhile; ?>
                      </select>
                    </div>
                    <?php else: ?>
                    <input type="hidden" name="task_id" value="<?php echo isset($_GET['tid']) ? $_GET['tid'] : '' ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="">Subject</label>
                        <input type="text" class="form-control form-control-sm" name="subject" value="<?php echo isset($subject) ? $subject : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="">Date</label>
                        <!-- Yahan pehle wala Smart Manual Logic (Aaj ki date default set hai) -->
                        <input type="date" class="form-control form-control-sm" name="date" value="<?php echo isset($date) ? date("Y-m-d",strtotime($date)) : date("Y-m-d") ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="">Start Time</label>
                        <!-- Smart Manual Logic (Abhi ka time default set hai) -->
                        <input type="time" class="form-control form-control-sm" name="start_time" value="<?php echo isset($start_time) ? date("H:i",strtotime("2020-01-01 ".$start_time)) : date("H:i") ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="">End Time</label>
                        <!-- Smart Manual Logic (Abhi ka time default set hai) -->
                        <input type="time" class="form-control form-control-sm" name="end_time" value="<?php echo isset($end_time) ? date("H:i",strtotime("2020-01-01 ".$end_time)) : date("H:i") ?>" required>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="form-group">
                        <label for="">Comment/Progress Description</label>
                        <textarea name="comment" id="" cols="30" rows="10" class="summernote form-control" required=""><?php echo isset($comment) ? $comment : '' ?></textarea>
                    </div>
                    
                    <!-- ================= FILE UPLOAD SECTION ================= -->
                    <div class="form-group">
                        <label for="" class="control-label">Attach File (Optional)</label>
                        <div class="custom-file">
                          <input type="file" class="custom-file-input rounded-circle" id="customFile" name="file_attachment" onchange="displayFileName(this,$(this))">
                          <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                        <?php if(isset($file_attachment) && !empty($file_attachment)): ?>
                            <small><i>Current File: <a href="assets/uploads/<?php echo $file_attachment ?>" target="_blank" download><?php echo $file_attachment ?></a></i></small>
                        <?php endif; ?>
                    </div>
                    <!-- ======================================================= -->
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function displayFileName(input,_this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                _this.siblings('.custom-file-label').html(input.files[0].name)
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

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
     $('.select2').select2({
        placeholder:"Please select here",
        width: "100%"
      });
     })
    $('#manage-progress').submit(function(e){
        e.preventDefault()
        start_load()
        $.ajax({
            url:'ajax.php?action=save_progress',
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