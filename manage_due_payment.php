<?php 
include 'db_connect.php'; 
if(isset($_GET['id'])){
$qry = $conn->query("SELECT * FROM duepayments where id= ".$_GET['id']);
foreach($qry->fetch_array() as $k => $val){
    $$k=$val;
}
}
?>
<div class="container-fluid">
    <form action="" id="manage-duepayment">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        <div id="msg"></div>

        <div class="form-group">
    <label for="" class="control-label">Due By: </label>
    <select class="form-control" name="dueby" id="dueby">
        <option value="Shohel" <?php echo isset($dueby) && $dueby == 'Shohel' ? 'selected' : '' ?>>Shohel</option>
        <option value="Jabir" <?php echo isset($dueby) && $dueby == 'Jabir' ? 'selected' : '' ?>>Jabir</option>
        <option value="RaiderBrother" <?php echo isset($dueby) && $dueby == 'RaiderBrother' ? 'selected' : '' ?>>Raider brothers</option>
        <option value="Renter" <?php echo isset($dueby) && $dueby == 'Renter' ? 'selected' : '' ?>>Renter</option>
        <option value="Others" <?php echo isset($dueby) && $dueby == 'Others' ? 'selected' : '' ?>>Others</option>
        <!-- Add more options as needed -->
    </select>
</div>


                
        <div class="form-group">
            <label for="" class="control-label">Description </label>
            <input type="text" class="form-control " name="descriptionfor"  value="<?php echo isset($descriptionfor) ? $descriptionfor :'' ?>" >
        </div>

        <div class="form-group">
            <label for="" class="control-label">Amount due: </label>
            <input type="number" class="form-control text-right" step="any" name="amountdue"  value="<?php echo isset($amountdue) ? $amountdue :'' ?>" >
        </div>
        
<div class="form-group">
    <label for="" class="control-label">Due Date: </label>
    <?php
        $duedate = isset($duedate) ? date('Y-m-d', strtotime($duedate)) : date('Y-m-d');
    ?>
    <input type="date" class="form-control" name="duedate" value="<?php echo isset( $duedate) ?  $duedate : date('Y-m-d') ?>">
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
   $('#biker_id').change(function(){
    if($(this).val() <= 0)
        return false;

    start_load()
    $.ajax({
        url:'ajax.php?action=get_tdetails',
        method:'POST',
        data:{id:$(this).val(),pid:'<?php echo isset($id) ? $id : '' ?>'},
        success:function(resp){
            if(resp){
                resp = JSON.parse(resp)

                console.log(resp);
                var details = $('#details_clone .d').clone()
                details.find('.tname').text(resp.name)
                details.find('.price').text(resp.price)
                details.find('.outstanding').text(resp.outstanding)
                details.find('.total_paid').text(resp.paid)
                details.find('.rent_started').text(resp.rent_started)
                details.find('.payable_weeks').text(resp.weeks)
                console.log(details.html())
                $('#details').html(details)
            }
        },
        complete:function(){
            end_load()
        }
    })
   })
    $('#manage-duepayment').submit(function(e){
       
        e.preventDefault()
        start_load()
        $('#msg').html('')
        $.ajax({
            url:'ajax.php?action=save_due_payment',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
                console.log(resp);
                if(resp==1){
                    alert_toast("Data successfully saved.",'success')
                        setTimeout(function(){
                            location.reload()
                        },1000)
                }
            }
        })
    })

    $(document).ready(function(){
    // Hide expense input fields initially
    $(".expense-for-inputfield").hide();
    $("#renter-name-forpayment").show();
    $("#paymentType").html("Payment Type:");

    $("#invoice-select option[value='AT']").show();
    $("#invoice-select option[value='AL']").show();
    $("#invoice-select option[value='BM']").show();
    $("#invoice-select option[value='CARD']").show();
    $("#details").show();


    $("#paymentfor").change(function(){

        var selectedOption = $(this).val();
        if(selectedOption === "Garage") {

        // Show expense input fields
        $(".expense-for-inputfield").show();
            $("#renter-name-forpayment").hide();
            $("#details").hide();
            $("#paymentType").html("Income By:");
  
        }else if(selectedOption === "Expense") {
            
            // Show expense input fields
            $(".expense-for-inputfield").show();
            $("#renter-name-forpayment").hide();
            $("#details").hide();
            $("#paymentType").html("Expense By:");
            $("#invoice-select option[value='AT']").hide();
            $("#invoice-select option[value='AL']").hide();
            $("#invoice-select option[value='BM']").hide();
            $("#invoice-select option[value='CARD']").hide();
        } else {
            // Hide expense input fields
            $(".expense-for-inputfield").hide();
            $("#renter-name-forpayment").show();
            $("#paymentType").html("Payment Type:");
            $("#details").show();

        }
     });
});
</script>