<?php 
	use App\Models\Model_app;
	$this->model_app = new Model_app;

	$idx['id_wisata'] = session()->get('id_wisata');
	$dtwisata = $this->model_app->getSelectedData('wisata',$idx)->getResult();
	foreach($dtwisata as $row){
		$id_wisata = $row->id_wisata;
		$nama_wisata = $row->nama_wisata;
	}
?>
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section mt-1 mb-2">
        <div class="section-title text-center">Formulir Tiket</div>
            <div class="card">
                <div class="card-body">
                    <form id="dataForm" action="<?php echo base_url('appadmin/prosestiket'); ?>" method="post">
						<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
						<div class="form-group boxed">
                            <div class="input-wrapper">
                                <div class="section-title"  for="tanggal_tiket">Tanggal Tiket</div>
                                <input type="date" class="form-control" value="<?= date('Y-m-d');?>" id="tgl" name="tgl" readonly>
                            </div>
                        </div>
						<?php 
						$no=1;
						foreach($dt_tarif as $row){ 
							$numb = $no++;
						?>
						<div class="form-group boxed">
                            <div class="input-wrapper">
                                <div class="section-title" for="<?= $numb;?>"><?= $row->nama_tarif;?></div>
								<div class="row">
									<div class="col-2 text-center">
										<button type="button" class="btn btn-icon btn-danger btn-number"  data-type="minus" data-field="quant[<?= $numb;?>]">
											<ion-icon name="remove-outline" role="img" class="glyphicon glyphicon-minus" aria-label="add outline"></ion-icon>
											<span class="glyphicon glyphicon-minus"></span>
										</button>
									</div>
									<div class="col-8 text-center">
										<input type="hidden" name="price[]" id="price[<?= $numb;?>]" value="<?= $row->nominal_tarif;?>">
										<input type="number" name="quant[]" id="quant[<?= $numb;?>]" class="form-control input-number text-center qty-input" id="tiket_dewasa" value="0" min="0" max="100">
									</div>
									<div class="col-2 text-center">
										<button type="button" class="btn btn-icon btn-success btn-number" data-type="plus" data-field="quant[<?= $numb;?>]">
											<ion-icon name="add-outline" role="img" class="glyphicon glyphicon-plus" aria-label="add outline"></ion-icon>
											<span class="glyphicon glyphicon-plus"></span>
										</button>
									</div>
								</div>
                            </div>
                        </div>
						
						<input type="hidden" id="namatarif[<?= $numb;?>]" name="namatarif[]" value="<?= $row->nama_tarif;?>">
						<input type="hidden" id="result[<?= $numb;?>]" name="result[]" class="result">
						<?php } ?>
						
						<button type="button" id="calculateButton" class="btn btn-primary btn-block mt-2">Proses</button>
                    </form>
                </div>
            </div>
        </div>
	</div>
	
	<script>
	document.getElementById('startdateId').value = new Date().toISOString().slice(0, 10);
	</script>
	

<script>
//plugin bootstrap minus and plus
//http://jsfiddle.net/laelitenetwork/puJ6G/
$('.btn-number').click(function(e){
    e.preventDefault();
    
    fieldName = $(this).attr('data-field');
    type      = $(this).attr('data-type');
    var input = $("input[id='"+fieldName+"']");
    var currentVal = parseInt(input.val());
    if (!isNaN(currentVal)) {
        if(type == 'minus') {
            
            if(currentVal > input.attr('min')) {
                input.val(currentVal - 1).change();
            } 
            if(parseInt(input.val()) == input.attr('min')) {
                $(this).attr('disabled', true);
            }

        } else if(type == 'plus') {

            if(currentVal < input.attr('max')) {
                input.val(currentVal + 1).change();
            }
            if(parseInt(input.val()) == input.attr('max')) {
                $(this).attr('disabled', true);
            }
        }
    } else {
        input.val(0);
    }
});
$('.input-number').focusin(function(){
   $(this).data('oldValue', $(this).val());
});
$('.input-number').change(function() {
    
    minValue =  parseInt($(this).attr('min'));
    maxValue =  parseInt($(this).attr('max'));
    valueCurrent = parseInt($(this).val());
    
    name = $(this).attr('name');
    if(valueCurrent >= minValue) {
        $(".btn-number[data-type='minus'][data-field='"+name+"']").removeAttr('disabled')
    } else {
        alert('Sorry, the minimum value was reached');
        $(this).val($(this).data('oldValue'));
    }
    if(valueCurrent <= maxValue) {
        $(".btn-number[data-type='plus'][data-field='"+name+"']").removeAttr('disabled')
    } else {
        alert('Sorry, the maximum value was reached');
        $(this).val($(this).data('oldValue'));
    }
});
$(".input-number").keydown(function (e) {
        // Allow: backspace, delete, tab, escape, enter and .
        if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
             // Allow: Ctrl+A
            (e.keyCode == 65 && e.ctrlKey === true) || 
             // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
                 // let it happen, don't do anything
                 return;
        }
        // Ensure that it is a number and stop the keypress
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
		}
    });
</script>

<script>
	$(document).ready(function() {
		$('#calculateButton').click(function() {
			<?php 
			$no=1;
			foreach($dt_tarif as $row){ 
			$number = $no++; ?>
			var price<?= $number;?> = parseFloat($('#price[<?= $number;?>]').val());
			var qty<?= $number;?> = parseFloat($('quant[<?= $number;?>]').val());
			var total<?= $number;?> = price<?= $number;?> * qty<?= $number;?>;
			$('#result<?= $number;?>').val(total<?= $number;?>);
			
			<?php } ?>
			
			var sum_result = 0;
			$('.result').each(function(){
				sum_result += +$(this).val();
				$('#total_result').val(sum_result);
			})
			
			var sum_qty = 0;
			$('.qty-input').each(function(){
				sum_qty += +$(this).val();
				$('#total_qty').val(sum_qty);
			})
			
			$('#dataForm').submit();

			// Example calculation: sum of input1 and input2
			// var result = input1 + input2;

			// Set the result in a hidden field to send to the server
			//$('#result').val(result);

			// Display the result in a modal
			// $('#calculatedResult').text(result);
			// $('#DialogForm').modal('show');
		});

		$('#submitForm').click(function() {
			$('#dataForm').submit();
		});
	});
</script>


