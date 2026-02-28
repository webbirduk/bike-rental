<?php 
include 'db_connect.php'; 
if(isset($_GET['id'])){
$qry = $conn->query("SELECT * FROM payments where id= ".$_GET['id']);
foreach($qry->fetch_array() as $k => $val){
    $$k=$val;
}
}
?>
<div class="container-fluid">
    <form action="" id="manage-payment">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
        <div id="msg"></div>

        <div class="form-group">
    <label for="" class="control-label">Payment For: </label>
    <select class="form-control" name="paymentfor" id="paymentfor">
        <option value="Rent" <?php echo isset($invoice) && $invoice == 'Rent' ? 'selected' : '' ?>>Rent</option>
        <option value="Garage" <?php echo isset($invoice) && $invoice == 'Garage' ? 'selected' : '' ?>>Garage</option>
        <option value="Expense" <?php echo isset($invoice) && $invoice == 'Expense' ? 'selected' : '' ?>>Expense</option>
        <option value="Claim" <?php echo isset($invoice) && $invoice == 'Clai' ? 'selected' : '' ?>>Claim</option>
        <option value="Others" <?php echo isset($invoice) && $invoice == 'Others' ? 'selected' : '' ?>>Others</option>
        <!-- Add more options as needed -->
    </select>
</div>

        <div class="form-group" id="renter-name-forpayment">
            <label for="" class="control-label">Biker</label>
            <select name="biker_id" id="biker_id" class="custom-select select2">
                <option value=""></option>

            <?php 
            $biker = $conn->query("SELECT *,concat(firstname,' ',lastname,' ') as name FROM bikers where status = 1 order by name asc");
            while($row=$biker->fetch_assoc()):
                
            ?>
            <option value="<?php echo $row['id'] ?>" <?php echo isset($biker_id) && $biker_id == $row['id'] ? 'selected' : '' ?>><?php echo ucwords($row['name']) ?></option>
            <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group" id="details">
            
        </div>


        <div class="form-group">
    <label for="" class="control-label" id="paymentType">Payment Type: </label>
    <select class="form-control" name="invoice" id="invoice-select">
        <option value="AK" <?php echo isset($invoice) && $invoice == 'AK' ? 'selected' : '' ?>>AK</option>
        <option value="SKA" <?php echo isset($invoice) && $invoice == 'SKA' ? 'selected' : '' ?>>SKA</option>
       
        
        <div>
        <!-- Add more options as needed -->
    </select>
</div>


                
        <div class="form-group expense-for-inputfield" style="display:none">
            <label for="" class="control-label">Description </label>
            <input type="text" class="form-control text-right" name="descriptionfor"  value="<?php echo isset($descriptionfor) ? $descriptionfor :'' ?>" >
        </div>
        
        <div class="form-group">
                <label for="" class="control-label">More Specific: </label>
                <select class="form-control" name="morespecific" id="morespecific">
                    <option value="Others" <?php echo isset($morespecific) && $morespecific == 'Others' ? 'selected' : '' ?>>Others</option>
                    <option value="Parts" <?php echo isset($morespecific) && $morespecific == 'Parts' ? 'selected' : '' ?>>Parts</option>
                    <option value="ebayParts" <?php echo isset($morespecific) && $morespecific == 'ebayParts' ? 'selected' : '' ?>>Ebay Parts</option>
                    <option value="maxParts" <?php echo isset($morespecific) && $morespecific == 'maxParts' ? 'selected' : '' ?>>Max Parts</option>
                    <option value="ayubParts" <?php echo isset($morespecific) && $morespecific == 'ayubParts' ? 'selected' : '' ?>>Ayub Parts</option>
                    <option value="raxParts" <?php echo isset($morespecific) && $morespecific == 'raxParts' ? 'selected' : '' ?>>Rax Parts</option>
                    <option value="mayonParts" <?php echo isset($morespecific) && $morespecific == 'mayonParts' ? 'selected' : '' ?>>Mayon Parts</option>
                    <option value="youtoParts" <?php echo isset($morespecific) && $morespecific == 'youtoParts' ? 'selected' : '' ?>>Youto Parts</option>
                    <option value="Salary" <?php echo isset($morespecific) && $morespecific == 'Salary' ? 'selected' : '' ?>>Salary</option>
                    <option value="Shohel" <?php echo isset($morespecific) && $morespecific == 'Shohel' ? 'selected' : '' ?>>Shohel</option>
                    <option value="Jabir" <?php echo isset($morespecific) && $morespecific == 'Jabir' ? 'selected' : '' ?>>Jabir</option>
                    <option value="RaiderBrother" <?php echo isset($morespecific) && $morespecific == 'RaiderBrother' ? 'selected' : '' ?>>Raider brothers</option>
                    <option value="Renter" <?php echo isset($morespecific) && $morespecific == 'Renter' ? 'selected' : '' ?>>Renter</option>
                    
                    <!-- Add more options as needed -->
                </select>
            </div>

        <div class="form-group">
            <label for="" class="control-label">Amount Paid: </label>
            <input type="number" class="form-control text-right" step="any" name="amount"  value="<?php echo isset($amount) ? $amount :'' ?>" >
        </div>
        
<div class="form-group">
    <label for="" class="control-label">Payment Date: </label>
    <?php
        // Assuming $paymentdate contains the date in the format "2024-03-31 11:20:55"
        $payment_date = isset($paymentdate) ? date('Y-m-d', strtotime($paymentdate)) : date('Y-m-d');
    ?>
    <input type="date" class="form-control" name="paymentdate" value="<?php echo isset( $payment_date) ?  $payment_date : date('Y-m-d') ?>">
</div>
</div>
    </form>
</div>
<div id="details_clone" style="display: none">
    <div class='d'>
        <large><b>Details</b></large>
        <hr>
        <p>Biker: <b class="tname"></b></p>
        <p>Rent Started: <b class='rent_started'></b></p>
        <p>Weekly Rental Rate: <b class="price"></b></p>
        <p>Payable Week: <b class="payable_weeks"></b></p>
        <p>Outstanding Balance: <b class="outstanding"></b></p>
        <p>Total Paid: <b class="total_paid"></b></p>
        <hr>
    </div>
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
    $('#manage-payment').submit(function(e){
        e.preventDefault()
        start_load()
        $('#msg').html('')
        $.ajax({
            url:'ajax.php?action=save_payment',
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