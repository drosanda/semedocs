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
      "sAjaxSource"    : "<?=base_url('api_admin/company/masterdata/')?>",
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
          gritter("<h4>Error</h4><p>Unable to retrieve data right now. Please try again later.</p>",'warning');
          $().btnSubmit('done');
        });
      },
  });

  // default text search
  $('.dataTables_filter input').attr('placeholder', 'Search');
  $("#filter_button").on("click",function(e){
    e.preventDefault();
    drTable.ajax.reload();
  });
}

$("#aauthorization").on("click",function(e){
    $("#modal_option").modal("hide");
    e.preventDefault();
    NProgress.start();
    $.get("<?=base_url("api_admin/company/masterdata/authorization/")?>"+ieid+"/").done(function(dt){
      if(dt.status == 200){
        $("#api_mobile_token_svg").attr("src",dt.data.api_mobile_token_svg);
        setTimeout(function(){
          NProgress.done();
          $("#modal_authorization").modal("show");
        },1000);
      }else{
        NProgress.done();
        gritter("<h4>Failed</h4><p>"+dt.message+"</p>","warning");
      }
    }).fail(function(){
      NProgress.done();
    });
  });
