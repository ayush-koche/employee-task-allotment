<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
  ob_start();
  // if(!isset($_SESSION['system'])){
    $system = $conn->query("SELECT * FROM system_settings")->fetch_array();
    foreach($system as $k => $v){
      $_SESSION['system'][$k] = $v;
    }
  // }
  ob_end_flush();
?>
<?php 
if(isset($_SESSION['login_id']))
header("location:index.php?page=home");
?>
<?php include 'header.php' ?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

  /* Enterprise SaaS UI Enhancements */
  body.login-page {
    background-color: #f3f4f6;
    background-image: 
      radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
      radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
      radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
    background-attachment: fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Plus Jakarta Sans', sans-serif;
    margin: 0;
  }

  .login-box {
    width: 100%;
    max-width: 480px; /* Wider for tabs */
    padding: 15px;
    position: relative;
    z-index: 10;
  }

  /* Branding */
  .brand-title {
    text-align: center;
    color: #ffffff;
    margin-bottom: 2rem;
  }
  
  .brand-title h1 {
    font-size: 2.2rem;
    font-weight: 700;
    letter-spacing: -0.5px;
    margin: 0;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
  }

  .brand-title p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 1rem;
    margin-top: 5px;
  }

  /* Main Card */
  .card {
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    overflow: hidden;
  }

  .card-body {
    padding: 2.5rem 2rem;
  }

  /* Role Selector Tabs */
  .role-selector {
    display: flex;
    background: #f1f5f9;
    border-radius: 12px;
    padding: 5px;
    margin-bottom: 2rem;
    position: relative;
  }

  .role-label {
    flex: 1;
    text-align: center;
    padding: 10px 5px;
    margin: 0;
    font-weight: 600;
    font-size: 0.9rem;
    color: #64748b;
    cursor: pointer;
    border-radius: 8px;
    transition: all 0.3s ease;
    z-index: 2;
  }

  .role-label.active {
    background: #ffffff;
    color: #0f172a;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  }

  /* Inputs */
  .input-group {
    margin-bottom: 1.5rem !important;
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    transition: all 0.3s ease;
  }

  .input-group:focus-within {
    border-color: #6366f1;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
  }

  .form-control {
    border: none !important;
    background: transparent !important;
    padding: 1.2rem 1rem;
    font-size: 1rem;
    font-weight: 500;
    color: #0f172a;
    box-shadow: none !important;
  }

  .form-control::placeholder {
    color: #94a3b8;
    font-weight: 400;
  }

  .input-group-text {
    background: transparent !important;
    border: none !important;
    color: #94a3b8;
    padding-right: 1.25rem;
    font-size: 1.2rem;
  }

  .input-group:focus-within .input-group-text {
    color: #6366f1;
  }

  /* Button */
  .btn-primary {
    background: #6366f1; /* Indigo SaaS Primary */
    border: none;
    border-radius: 12px;
    padding: 0.9rem;
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
    width: 100%;
    transition: all 0.3s ease;
    margin-top: 10px;
  }

  .btn-primary:hover {
    background: #4f46e5;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
  }

  .alert-danger {
    background-color: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
    border-radius: 10px;
    padding: 1rem;
    font-weight: 500;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
  }
</style>

<body class="hold-transition login-page">
<div class="login-box">
  
  <div class="brand-title">
    <h1>Employee Task Allotment</h1>
    <p>Sign in to your account</p>
  </div>
  
  <div class="card">
    <div class="card-body">
      <form action="" id="login-form">
        
        <input type="hidden" name="login_type" id="login_type" value="3"> <div class="role-selector">
          <label class="role-label" data-role="1" id="tab-admin">Admin</label>
          <label class="role-label" data-role="2" id="tab-manager">Project Manager</label>
          <label class="role-label active" data-role="3" id="tab-employee">Employee</label>
        </div>

        <div class="input-group">
          <input type="email" class="form-control" name="email" required placeholder="Email Address">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-4">
          <input type="password" class="form-control" name="password" required placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        
        <button type="submit" class="btn btn-primary btn-block">Secure Login</button>
      </form>
    </div>
  </div>
</div>

<script>
  $(document).ready(function(){
    
    // Handle Role Selection UI and Data
    $('.role-label').click(function(){
      // Remove active class from all
      $('.role-label').removeClass('active');
      // Add active class to clicked tab
      $(this).addClass('active');
      // Update hidden input value for the backend (1=Admin, 2=Manager, 3=Employee)
      $('#login_type').val($(this).attr('data-role'));
    });

    // Form Submission
    $('#login-form').submit(function(e){
      e.preventDefault();
      start_load();
      if($(this).find('.alert-danger').length > 0 )
        $(this).find('.alert-danger').remove();
      
      let btn = $(this).find('button[type="submit"]');
      let originalText = btn.text();
      btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Authenticating...');
      btn.prop('disabled', true);

      $.ajax({
        url:'ajax.php?action=login',
        method:'POST',
        data:$(this).serialize(), // This now includes 'login_type' automatically
        error:err=>{
          console.log(err);
          end_load();
          btn.text(originalText);
          btn.prop('disabled', false);
        },
        success:function(resp){
          if(resp == 1){
            location.href ='index.php?page=home';
          }else{
            // Adding a shake animation class for errors (requires animate.css or similar, but looks good as an alert too)
            $('#login-form').prepend('<div class="alert alert-danger">Invalid credentials or role selected.</div>');
            end_load();
            btn.text(originalText);
            btn.prop('disabled', false);
          }
        }
      });
    });
  });
</script>

<?php include 'footer.php' ?>
</body>
</html>