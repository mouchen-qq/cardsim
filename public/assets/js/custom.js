(function () {
  "use strict";
  var options = {}
	var notifier = new AWN(options);

  let table = new DataTable('#data_table',{
    oLanguage: {
      sLengthMenu: "<select style='font-size: 0.9em;' class='my-auto ti-form-input ml-4'>"+
                    "<option value='50'>عرض 50</option>"+
                    "<option value='100'>عرض 100</option>"+
                    "<option value='200'>عرض 200</option>"+
                    "</select>",
    sSearch: "",
    "oPaginate": {
      "sPrevious": "<i class='ri-arrow-right-s-line'></i>",
      "sNext": "<i class='ri-arrow-left-s-line'></i>"
    }
  },
    "iDisplayLength": 50,
    "ordering": false,
    buttons: [],
  dom: '<"actions">Blfrtip',
  });
  $('div.dataTables_length').addClass('d-inline-block');
  $('div.dataTables_filter input').addClass('pt-2 pb-2 w-72 ti-form-input ').attr("placeholder", "بحت");

  $('.dropdown').on('click',function(){
    $(this).next().toggleClass('hidden');
  });

  $('html').on('change','.toggleshow',function(){
    $(this).closest('div').next('div').slideToggle();
  });
  $('html').on('click','.close_alert',function(){
    $(this).closest('.ti-toast').fadeOut();
  });
  
  $('html').on('click','.copy_this',function(){
    var textToCopy = $(this).text().trim();
    var tempTextarea = $('<textarea>');
    $('body').append(tempTextarea);
    tempTextarea.val(textToCopy).select();
    document.execCommand('copy');
    tempTextarea.remove();
    notifier.success('تم نسخ النص')
  }); 
  


})();
/*------table search ----*/

$('html').on('keyup','.table_search_users',function(){
  var parms = get_parm();
  get_full_data(1,parms,url);
});
$('html').on('click','.table-content .pagination a',function(e){
  e.preventDefault(); 
  if (e.target.classList[1] == 'orders_pagination') {
                return;
            }
  window.scrollTo(0,0);
  var page = $(this).attr('href').split('page=')[1];
  var parms = get_parm();
  get_full_data(page,parms,url);
});

function CustomGetData(page = 1,parms,url){
  $('.order_loader').fadeIn();
  $.ajax({
      url: url+"?page="+page,
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data:parms,
      success: function(response) {
        clearTimeout(timeoutId);
        var timeoutId = setTimeout(function() { 
            $('.order_loader').fadeOut();
            if (response.msg == 'warning') {
                $('.table-content').html('<div class="intro-y text-center dark:text-white bg-gray-100 dark:bg-gray-800 md:p-6 p-4 rounded-xl "> <span class="md:text-base text-sm">لايوجد بيانات لعرضها</span> </div>');
            }else{
                $('.table-content').html(response.message);
            }
          }, 500);
      }
  });
}
function debounce(func, wait) {
  let timeout;
  return function(...args) {
      const context = this;
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(context, args), wait);
  };
}
const get_full_data = debounce(CustomGetData, 300);
/*-------end table search ----------*/