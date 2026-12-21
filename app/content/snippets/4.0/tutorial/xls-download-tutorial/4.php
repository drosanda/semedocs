$('#button_xls').on('click',function(e){
    e.preventDefault();
    $('.btn-submit').prop('disabled',true);
    $('.icon-submit').addClass('fa-circle-o-notch');
    $('.icon-submit').addClass('fa-spin');

    var start_date = $("#fl_start_date").val();
    var end_date = $("#fl_end_date").val();
    var url = '<?=base_url('laporan/pengiriman/download_xls/') ?>';
    url = url + '/?start_date='+start_date+'&end_date='+end_date;

    setTimeout(function(){
        $('.btn-submit').prop('disabled',false);
        $('.icon-submit').removeClass('fa-circle-o-notch');
        $('.icon-submit').removeClass('fa-spin');
        window.location = url;
    },999);
});
