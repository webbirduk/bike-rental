<?php 
include 'db_connect.php'; 
if(isset($_GET['id'])){
$qry = $conn->query("SELECT * FROM dailyactivities where id= ".$_GET['id']);
foreach($qry->fetch_array() as $k => $val){
    $$k=$val;
}
}
?>
<div class="container-fluid">
    <form action="" id="manage-activities">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        <div id="msg"></div>


        <div class="form-group">
            <label for="" class="control-label">Bike No </label>
            <input type="text" class="form-control " name="bikeno"  value="<?php echo isset($bikeno) ? $bikeno :'' ?>" >
        </div>

                
        <div class="form-group">
            <label for="" class="control-label">Service info </label>
            <input type="text" class="form-control " name="serviceinfo"  value="<?php echo isset($serviceinfo) ? $serviceinfo :'' ?>" >
        </div>

        
        
<div class="form-group">
    <label for="" class="control-label">Service Date: </label>
    <?php
        $servicedate = isset($servicedate) ? date('Y-m-d', strtotime($servicedate)) : date('Y-m-d');
    ?>
    <input type="date" class="form-control" name="servicedate" value="<?php echo isset( $servicedate) ?  $servicedate : date('Y-m-d') ?>">
</div>
</div>
    </form>
</div>

<script>
    $(document).ready(function(){
        if('<?php echo isset($id)? 1:0 ?>' == 1)
             $('#biker_id').trigger('change') 
    })
   $('.select2').select2({
    placeholder:"Please Select Here",
    width:"100%"
   })
  
    $('#manage-activities').submit(function(e){
       
        e.preventDefault()
        start_load()
        $('#msg').html('')
        $.ajax({
            url:'ajax.php?action=save_daily_activities',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
               
                if(resp==1){
                    alert_toast("Data successfully saved.",'success')
                        setTimeout(function(){
                            location.reload()
                        },1000)
                }
            }
        })
    })


</script>