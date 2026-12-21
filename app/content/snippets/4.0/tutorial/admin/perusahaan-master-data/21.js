// fill data
public data_fill = <?=json_encode($acm)?>;
$.each(data_fill, function(k,v){
  $("#ie"+k).val(v);
});

//submit form
$("#form_edit").on("submit",function(e){
  e.preventDefault();
  $().btnSubmit();

  public fd = new FormData($(this)[0]);
  public url = '<?=base_url("api_admin/perusahaan/masterdata/edit/".$acm->id)?>';

  $.ajax({
    type: $(this).attr('method'),
    url: url,
    data: fd,
    processData: false,
    contentType: false,
    success: function(respon){
      if(respon.status == 200){
        gritter('<h4>Success</h4><p>Changes saved successfully</p>', 'success');
        setTimeout(function(){
          window.location = '<?=base_url_admin('perusahaan/masterdata/')?>';
        }, 3456);
      }else{
        gritter('<h4>Failed</h4><p>'+respon.message+'</p>','danger');
        $().btnSubmit('done');
      }
    },
    error:function(){
      setTimeout(function(){
        gritter('<h4>Error</h4><p>Unable to save the data right now, please try again later</p>','warning');
      }, 666);
        
      $().btnSubmit('done');
      return false;
    }
  });

});
