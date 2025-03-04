
<script src="{{asset('assets/js/choices.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
    var options = {}
    var notifier = new AWN(options);
    
    /*------------START API PANEL CODE --------*/
    //check min and max prices
    function check_panel_api_max_min_prices(){
      $('.panel_api_price_show').removeClass('text-primary text-danger')
      var prices = $(".panel_api_price_def").map(function() {
        return parseFloat($(this).val());
      }).get(); 
      
      // Find the lowest and highest price
      var minPrice = Math.min.apply(null, prices);
      var maxPrice = Math.max.apply(null, prices);
      
      var minPriceInput = $(".panel_api_price_def").filter(function() {
        return parseFloat($(this).val()) === minPrice;
      });

      var maxPriceInput = $(".panel_api_price_def").filter(function() {
        return parseFloat($(this).val()) === maxPrice;
      });

      minPriceInput.closest('td').find('.panel_api_price_show').addClass("text-primary");
      maxPriceInput.closest('td').find('.panel_api_price_show').addClass("text-danger");

    }
    check_panel_api_max_min_prices();
    //check if all api has same qty
    let firstValue = $('.panel_api_for_quantity').first().val();
    let allSame = true;

    $('.panel_api_for_quantity').each(function() {
        if ($(this).val() !== firstValue) {
            allSame = false;
            return false;
        }
    });

    if (allSame) {
      $('.panel_api_for_quantity_all').val(firstValue);
    }
    function find_lowest_price_api() {
      if ($('#automatic_choose_lowest_price').is(":checked")) {
        var lowestPriceInput = null;
        var lowestPrice = Infinity;

        $('.panel_api_price').each(function() {
            var price = parseFloat($(this).val()); // Get the value and convert it to a number
            if (price < lowestPrice) {
                lowestPrice = price;
                lowestPriceInput = $(this); // Store the input with the lowest price
            }
        });

        if (lowestPriceInput) {
            lowestPriceInput.closest('tr').find('.update_this_api_radio').click();
        }
      } 
      check_panel_api_max_min_prices();
        
    }

    $("html").on('change','.select_provider', function() {
          var provider = $('option:selected', this).val();
          if (provider != '') {
            $('.provider_info').html('<div class="p-4 flex justify-center"> <div class="ti-spinner w-8 h-8 text-primary" aria-label="loading"> <span class="sr-only">Loading...</span> </div> </div>');
            $.ajax({
              url: "{{route('admin.get_api_products')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data:{
              "_token": "{{ csrf_token() }}",
              provider:provider,
              },
              success: function(response) {
                $('.provider_info').html(response.message);
                $('.choices-apis').select2();
              },
              error: function(response) {
                $('.provider_info').html('<div class="p-4">خطأ فالإتصال</div>');
              }
          });  

          }else{
            $('.provider_info').html('');
          }
      }); 
      function callNumbersApis(){
        $('.load_number_data').html('');
        var provider = $('option:selected', '.selected_api').val();
        if (provider != '') {
            $.ajax({
              url: "{{route('admin.get_number_products')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data:{
              "_token": "{{ csrf_token() }}",
              provider:provider,
              },
              success: function(response) {
                $('.load_number_data').html(response.message);
                $('.select2').select2();
              },
              error: function(response) {
              // $('.provider_info').html('<div class="p-4">خطأ فالإتصال</div>');
              }
          });  

        }else{
          $('.load_number_data').html('');
        }
      }
      $("html").on('change','.selected_api', function() {
          callNumbersApis();
      }); 
      $("html").on('click','.show_api_number_details', function() {
          if ($('.selected_api').val() == '') {
            alert('يرجى إخيار مزود الخدمة')
          }else{
            callNumbersApis();
          }
      }); 
      
      $('html').on('change','.api_number_country',function() {
          var product_name = $('option:selected', this).text();
          $('.api_number_country_name').val(product_name);
      });
      
      $('html').on('click','.show_api_number_details',function() {
          $('.hide-edit-number-api').removeClass('hidden');
      });
      function panel_api_for_quantity_fun(){
        $('.panel_api_for_quantity').each(function() {
            var quantity = $(this).val() > 0 ? $(this).val() : 1;
            var priceInput = $(this).closest('tr').find('.panel_api_price_show');
            var price = $(this).closest('tr').find('.panel_api_price_def').val();
            var price_calculated = parseFloat(price) * parseFloat(quantity);
            priceInput.val(parseFloat(price_calculated.toFixed(8)));//
        });
      }
      $('html').on('change keyup','.panel_api_for_quantity_all', function() {
        var value = $(this).val() > 0 ? $(this).val() : 1;
        $('.panel_api_for_quantity').val(value);
        panel_api_for_quantity_fun();
      });
      $('html').on('change keyup','.panel_api_for_quantity', function() {
        panel_api_for_quantity_fun();
      });  
      $('html').on('click','.add_new_api', function() {
        var _this = $('option:selected', '.choices-apis'),
            id = _this.val(),//id
            provider = $('option:selected', '.select_provider').text(),
            name = _this.data('name'),
            price = _this.data('price'),
            available = _this.data('available');

            var countRows = $('.custom_api_rows tr').length;
            var panel_api_for_quantity_all = $('.panel_api_for_quantity_all').val();
            const apiNewRow = `
                          <tr>
                            <td>
                              <input type="hidden" class="update_this_api_radio_value" name="panel_api_default[]" value="${countRows == 0 ? 'on' : 'off'}">
                              <input type="radio"  name="panel_api_default_draft" ${countRows == 0 && 'checked'} class="ti-form-radio update_this_api_radio" id="radio-1" ></td>
                            <td>
                              <input type="hidden" class="update_this_api_checkbox_value" name="panel_api_status[]" value="on">
                              <input type="checkbox" name="panel_api_status_draft" checked id="hs-small-switch" class="update_this_api_checkbox ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5" >
                            </td>
                            <td>
                              <input type="text" readonly class="border-none p-0 text-sm" value="${provider}" name="panel_api_provider[]" />
                            </td>
                            <td title="product api ID : ${id}">
                              <input type="text" readonly class="border-none p-0 text-sm" value="${name}" name="panel_api_product_name[]"  />
                              <input type="hidden" value="${id}" name="panel_api_product_id[]"  />
                            </td>
                            <td>
                                  <input type="number" name="panel_api_for_quantity[]" class="my-auto ti-form-input p-2 text-sm for_qty_xwith panel_api_for_quantity" value="${ panel_api_for_quantity_all > 0 ? panel_api_for_quantity_all : 1}" />
                            </td>
                            <td>
                              <input type="text" readonly class="border-none p-0 text-sm panel_api_price panel_api_price_show" value="${price}"  />
                              <input type="hidden" readonly class="border-none p-0 text-sm panel_api_price panel_api_price_def" value="${price}" name="panel_api_price[]"  />
                            </td>
                            <td><input type="hidden" value="${available ? '1' : '0'}" class="panel_api_available" name="panel_api_available[]"/> <span class="panel_api_available_bg w-4 h-4 bg-${available ? 'success' : 'danger'} rounded-full block"></span></td>
                            <td>
                              <input type="hidden" class="update_this_api_checkbox_value" name="panel_api_reponde[]" value="on">
                              <input type="checkbox" checked name="panel_api_reponde_draft" id="hs-small-switch" class="update_this_api_checkbox ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5"></td>
                            <td>
                              <input type="hidden" class="update_this_api_checkbox_value" name="panel_api_reject[]" value="on">
                              <input type="checkbox" checked name="panel_api_reject_draft" id="hs-small-switch" class="update_this_api_checkbox ti-switch shrink-0 w-11 h-6 before:w-5 before:h-5">
                            </td>
                            <td class="flex items-center gap-1">
                              <button type="button" data-provider="${provider}" data-product-id="${id}" class="sync_api_refresh ti-btn rounded-md bg-pink-500 text-white w-7 h-7"><i class="ri-restart-line"></i></button>
                              <button type="button" class="remove_custom_api w-7 h-7 font-bold text-lg ti-btn rounded-md bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10"><i class="ri-close-line"></i></button>
                            </td>
                          </tr>
                          `;
            $('.custom_api_rows').append(apiNewRow);
            $('.clos_this_new_api_modal').click();
            $('.provider_info').html('');
            $('.select_provider').val('');
            panel_api_for_quantity_fun();
            find_lowest_price_api();
      });  
      $("html").on('click','.remove_custom_api',function(){
        $(this).closest('tr').remove();
            find_lowest_price_api();
      });
      $("html").on('change','.update_this_api_radio',function(){
        $('.update_this_api_radio_value').val('off');
        $(this).closest('td').find('.update_this_api_radio_value').val('on');
      });
      $("html").on('change','.update_this_api_checkbox',function(){
        var isChecked = $(this).is(':checked');
        $(this).closest('td').find('.update_this_api_checkbox_value').val(isChecked ? 'on' : 'off');
      });
    /*------------END API PANEL CODE --------*/
  /*-----------JS CODES --------*/
  $("html").on('change','.update_this_children_checkbox',function(){
    var isChecked = $(this).is(':checked');
    $(this).closest('td').find('.update_this_children_checkbox_value').val(isChecked ? 'active' : 'inactive');
  });
  $("html").on('change','.cities_visibility', function() {
        var type = $('option:selected', this).val();
          if (type != 'all') {
            $('.select_city').slideDown();
          }else{
            $('.select_city').slideUp();
          }
      });  
    $("html").on('change','.users_visibility', function() {
      var type = $('option:selected', this).val();
        if (type != 'all') {
          $('.select_users').slideDown();
        }else{
          $('.select_users').slideUp();
        }
    });

    $('html').on('change','.product__type',function(){
      $('.checkbox_merge_product').prop('checked', false);
    
      var this__value = $(this).val();


      $('.apis_section').hide();
      $('.numbers_section').hide();

      if (this__value == 'manually') {
      
      }else if (this__value == 'apis') {
        $('.apis_section').show();
      }else if(this__value == 'cards'){
      }else if(this__value == 'numbers'){
        $('.numbers_section').show();
      }
    });
   /*-----------JS CODES --------*/

  $('#choose_dist').select2();//select user custom prices
  $('.select2').select2();//for comanies

    /* multi select with remove button */
  new Choices(//cities filter
    '#choices-multiple-remove-button',
    {
      allowHTML: true,
      removeItemButton: true,
    }
  );  
  // new Choices(//users filter
  //   '#choices-multiple-users',
  //   {
  //     allowHTML: true,
  //     removeItemButton: true,
  //   }
  // ); 
    function fix_number(value){
      return parseFloat(value.toFixed(8));
    }
  (function () {
    "use strict";
    
    //start currency change code
    function currency_changed_key(){
      var code = $('.currency_selected option:selected').data('key');
      $('.currency__code').text(code);
    }
    currency_changed_key();
    $('html').on('change','.currency_selected',function(){
      currency_changed_key()
    });
    //end currency change code
    /*------- START CALCULE PRICE ------*/
    function CalcSalePrice(){
      var profit_rate = parseFloat($('.profit_rate').val()) || 0,
          cost_price = parseFloat($('.cost_price').val()) || 0,
          for_quantity = parseFloat($('.for_quantity').val()) || 1;
          if (cost_price > 0) {
              var sale_price = cost_price + ((cost_price * profit_rate) / 100);

              $('.cost_price').closest('.space-y-2').find('.show_for_quantity_price').val(fix_number(cost_price / for_quantity));
              
              if ($.isNumeric($('.profit_rate').val()) ) {
                $('.sale_price').closest('.space-y-2').find('.show_for_quantity_price').val(fix_number(sale_price / for_quantity));
                $('.sale_price').val(fix_number(sale_price));
              }
            }else{
              $('.cost_price').closest('.space-y-2').find('.show_for_quantity_price').val(0);
              
              if ($.isNumeric($('.profit_rate').val()) ) {
                $('.sale_price').closest('.space-y-2').find('.show_for_quantity_price').val(0);
                $('.sale_price').val(0);
              }
            }
          
          
        
    }
    $("html").on('change keyup','.sale_price', function() {
          var sale_price = parseFloat($(this).val()) || 0;
          var for_quantity = parseFloat($('.for_quantity').val()) || 1;
          $('.sale_price').closest('.space-y-2').find('.show_for_quantity_price').val(fix_number(sale_price / for_quantity));
          //$('.sale_price').val(fix_number(sale_price));
    });
    $("html").on('change keyup','.profit_rate,.cost_price,.for_quantity', function() {
      CalcSalePrice();
    });
    /*------- END CALCULE PRICE ------*/


     /* --------------- START CUSTOM PRICES ------------*/
    $('html').on('click','.addNewNote',function(){
      $('.error_data').text('');
      var custom_user = $('.custom_user').val();
      var custom_user_text = $('.custom_user option:selected').text();
      var custom_price = $('.custom_price').val();
      if (custom_user == '') {
        $('.error_data').text('يرجى إختيار المستخدم');
      }else if(custom_price <= 0 ){
        $('.error_data').text('يرجى إختيار قيمة اعلى من 0');
      }else{
        const newCustomPriceRow = `
              <tr>
                <td>${custom_user_text} <input type="text" value="${custom_user}" name="custom_user[]" class="hidden" /></td>
                <td>${custom_price} <input type="text" value="${custom_price}" name="custom_price[]" class="hidden" /></td>
                <td>
                  <button type="button" class="remove_custom_price w-8 h-8 font-bold text-lg ti-btn rounded-full bg-red-500 text-white hover:bg-red-600 focus:ring-red-500 dark:focus:ring-offset-white/10">
                    <i class="ri-close-line"></i>
                  </button>
                </td>
              </tr>`;  
        $('.custom_prices').append(newCustomPriceRow);
        $('.custom_user').val('');
        $('.custom_price').val(0);
        $('.close_this_modal').click();
      }
      
    }); 
    $("html").on('click','.remove_custom_price',function(){
      $(this).closest('tr').remove();
    });
    /* --------------- END CUSTOM PRICES ------------*/

     
    
      $("html").on('submit','#addForm', function(e) {
          e.preventDefault();
        
            //validation code
            var type = $('.product__type').val();
            var btnText = $("#saveBtn").text();
            if(type == 'apis' && ($(".custom_api_rows tr").length == 0 || $('.update_this_api_radio:checked').length == 0)){
              Swal.fire({
                icon: 'warning',
                title: 'يرجى إضافة مزود خدمة API والتحقق من الإفتراضي ',
                showConfirmButton: false,
              })
            }else if($('.cities_visibility').val() != 'all' && $('.selected_cities').val() == ''){
              Swal.fire({
                icon: 'warning',
                title: 'يرجى إختيار المناطق',
                showConfirmButton: false,
              })
            }else{
              $("#saveBtn").html('<span class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </span> <span> جاري ...').attr('disabled', 'disabled');
              var link = $("#addForm").attr('action');
              $.ajax({
                  url: link,
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  type: "POST",
                  data: new FormData(this),
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      
                      $('input, select, .select2-selection').removeClass('!border-danger');
                      $('.errorspan').remove();
                      $("#saveBtn").html(btnText).removeAttr('disabled');
                      
                      if (response.msg == 'warning') {
                        $.each(response.message, function(index, item) {
                            $('input[name='+ index +'], select[name='+ index +']').addClass('!border-danger');
                            $('input[name='+ index +'], select[name='+ index +']').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                            if (index == 'company_id') {
                              $('.select2-selection').addClass('!border-danger');
                              $('.select2-selection').prev('label').append('<span class="errorspan text-red-500">'+ item +'</span>');
                            }
                        });
                    
                        Swal.fire({
                          icon: 'warning',
                          title: 'يرجى التحقق من الخانات الإجبارية',
                          showConfirmButton: false,
                        })

                      }else{
                        setTimeout(function() { 
                            Swal.fire({
                            icon: 'success',
                            title: 'تمت العملية بنجاح',
                            showConfirmButton: false,
                            timer: 1500
                          }).then((result) => {
                            window.location.href = `/admin/products/${response.id}/edit`;
                          })
                        }, 500);
                      }
                  },
                  error: function(response) {
                      $("#saveBtn").html(btnText).removeAttr('disabled');
                  }
              });
            }
          
      });
  
      $('html').on('click','.sync_api_refresh_all',function () {
        
        $('.sync_api_refresh').click();
      });
      $('html').on('click','.sync_api_refresh',function () {
          
          var _this = $(this);

          _this.html('<div class="flex justify-center"><div class="ti-spinner w-5 h-5 text-white" aria-label="loading"></div></div>');
  
          var provider_name = _this.data('provider');
          var provider_product_id = _this.data('product-id');
       
          $.ajax({
              url: "{{route('admin.product_sync_api')}}",
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              data:{
              "_token": "{{ csrf_token() }}",
              provider_name:provider_name,
              provider_product_id:provider_product_id,
              },
              success: function(response) {
                  _this.html('<i class="ri-restart-line"></i>');
                  
                  if (response.msg == 'success') {
                    if (response.data != '') {
                      var qty = _this.closest('tr').find('.panel_api_for_quantity').val();
                      var arr = response.data;
                      var price = arr.price;
                      var available = arr.available;
                      var newP = price * Number(qty);
                      
                      _this.closest('tr').find('.panel_api_price_show').val(newP.toFixed(7));
                      _this.closest('tr').find('.panel_api_price_def').val(price);
                      _this.closest('tr').find('.panel_api_available').val(available ? '1' : '0');
                      _this.closest('tr').find('.panel_api_available_bg').removeClass('bg-success bg-danger').addClass(available ? 'bg-success' : 'bg-danger');

                      notifier.success(response.message);
                    }else{
                      alert('لم يتم ايجاد المنتج'); 
                    }
                    find_lowest_price_api();
                  }else{
                    notifier.alert(response.message);
                  }
              },
              error: function(response) {
                  
              }
          });

      });
  })();
  </script>