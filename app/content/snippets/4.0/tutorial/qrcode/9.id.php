var drTable = {};
var ieid = '';
App.datatables();

if(jQuery('#drTable').length>0){
  drTable = jQuery('#drTable')
  .on('preXhr.dt', function ( e, settings, data ){
    $().btnSubmit();
  }).DataTable({
      "order"        : [[ 0, "desc" ]],
      "responsive"      : true,
      "bProcessing"    : true,
      "bServerSide"    : true,
      "sAjaxSource"    : "<?=base_url('api_admin/perusahaan/masterdata/')?>",
      "fnServerParams": function ( aoData ) {
        aoData.push(
          { "name": "utype", "value": $("#fl_utype").val() },
          { "name": "is_active", "value": $("#fl_is_active").val() }
        );
      },
      "fnServerData": function (sSource, aoData, fnCallback, oSettings) {
        oSettings.jqXHR = $.ajax({
          dataType   : 'json',
          method     : 'POST',
          url     : sSource,
          data     : aoData
        }).done(function (response, status, headers, config) {
          console.log(response);

          $('#drTable > tbody').off('click', 'tr');
          $('#drTable > tbody').on('click', 'tr', function (e) {
            e.preventDefault();
            var id = $(this).find("td").html();
            ieid = id;
            $("#modal_option").modal("show");
          });

          $().btnSubmit('done');

          fnCallback(response);
        }).fail(function (response, status, headers, config) {
          gritter("<h4>Error</h4><p>Tidak dapat mengambil data sekarang, silahkan coba lagi nanti</p>",'warning');
          $().btnSubmit('done');
        });
      },
  });

  // pencarian data default text
  $('.dataTables_filter input').attr('placeholder', 'Cari');
  $("#filter_button").on("click",function(e){
    e.preventDefault();
    drTable.ajax.reload();
  });
}

$("#aotorisasi").on("click",function(e){
    $("#modal_option").modal("hide");
    e.preventDefault();
    NProgress.start();
    $.get("<?=base_url("api_admin/perusahaan/masterdata/otorisasi/")?>"+ieid+"/").done(function(dt){
      if(dt.status == 200){
        $("#api_mobile_token_svg").attr("src",dt.data.api_mobile_token_svg);
        setTimeout(function(){
          NProgress.done();
          $("#modal_otorisasi").modal("show");
        },1000);
      }else{
        NProgress.done();
        gritter("<h4>Failed</h4><p>"+dt.message+"</p>","warning");
      }
    }).fail(function(){
      NProgress.done();
    });
  });
