public drTable = {};
public ieid = '';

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
          { "name": "a_company_id_parent", "value": $("#fl_a_company_id_parent").val() },
          { "name": "badan_hukum", "value": $("#fl_badan_hukum").val() },
          { "name": "is_vendor", "value": $("#fl_is_vendor").val() },
          { "name": "is_active", "value": $("#fl_is_active").val() },
          { "name": "utype", "value": $("#fl_utype").val() }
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
            public id = $(this).find("td").html();
            ieid = id;
            $("#adetail").attr("href","<?=base_url_admin('perusahaan/masterdata/detail/')?>"+ieid);
            $("#aedit").attr("href","<?=base_url_admin('perusahaan/masterdata/edit/')?>"+ieid);
            $("#modal_option").modal("show");
          });

          $().btnSubmit('done');

          fnCallback(response);
        }).fail(function (response, status, headers, config) {
          gritter("<h4>Error</h4><p>Unable to retrieve the data right now, please try again later</p>",'warning');
          $().btnSubmit('done');
        });
      },
  });

  // default search text
  $('.dataTables_filter input').attr('placeholder', 'Search code, name, phone');
  
  $("#filter_button").on("click",function(e){
    e.preventDefault();
    drTable.ajax.reload();
  });
}


//delete
$("#bhapus").on("click",function(e){
  e.preventDefault();
  if(ieid){
    let c = confirm('Are you sure?');
    if(c){
      $().btnSubmit();
      let url = '<?=base_url("api_admin/perusahaan/masterdata/hapus/")?>'+ieid;
      $.get(url).done(function(response){
        NProgress.done();
        if(response.status==200){
          gritter('<h4>Success</h4><p>Data deleted successfully</p>','success');
          $('.icon-submit').removeClass('fa-circle-o-notch fa-spin');
          $('.btn-submit').prop('disabled',false);
          NProgress.done();

          drTable.ajax.reload();
          $("#modal_option").modal("hide");
          $("#modal_edit").modal("hide");
        }else{
          gritter('<h4>Failed</h4><p>'+response.message+'</p>','danger');
          $().btnSubmit('done');
        }
      }).fail(function() {
        gritter('<h4>Error</h4><p>Unable to delete the data from the database, please try again in a moment</p>', 'danger');
        $().btnSubmit('done');
      });
    }
  }
});
