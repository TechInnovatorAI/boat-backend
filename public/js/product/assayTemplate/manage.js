$(document).ready(function(){
	function reorder(){
		let i = 1;
			$(".valueColumn").each(function( index ) {
				$(this).html('Value '+i);
				i++;
			});
	}

  $(document).on('click','.add-column',function(e){
    e.preventDefault();
      let length = $(".scrollmenu div").length;
      let x = length-1;
      let html = '<div class="valueHtml cursor-move">\
      <label class="text-center cursor-move"><span class="valueColumn">Value '+length+'</span>  </label>';
      $.each(units, function (key, val) {
        html +='<span class="pb-10" style="padding: 0">\
          <input type="text" class="form-control" required name="data['+x+'][unit]['+val.id+']">\
        </span>';
      });
			if (qualitativeExists) {
				html += '<span class="pt-10" style="border-top: 1px solid; padding: 0">\
				<input type="number" class="form-control qualitative-unit-input" name="data['+x+'][unit_graph][7]">\
				</span>';
			}
			html += '<span class="pt-10 pb-10 mb-10" style="border-bottom: 1px solid; padding: 0">\
			<input type="number" min="0" step="any" class="form-control base-unit-input" ' + (baseUnit?.id ? '' : 'disabled') + ' ' + 'data-column="' + x + '" data-base="'+ (baseUnit?.id ?? 0) + '" name="data['+x+'][unit_graph][' + baseUnit?.id + ']">\
			</span>';

			$.each(unitMasterAssay, function (key, val) {
        html +='<span class="pb-10" style="padding: 0">\
          <input type="text" readonly class="form-control second-unit second-unit-'+x+ ' second-unit-'+x+ '-'+ val.id + '" required name="data['+x+'][unit_graph]['+val.id+']">\
        </span>';
      });

      html +='<span class="pt-10" style="border-top: 1px solid">\
        <input type="checkbox" value="1" name="data['+x+'][visible]">\
      </span>\
      <span class="pt-15">\
        <input type="checkbox" value="1" name="data['+x+'][read_only]">\
      </span>\
      <span class="pt-12">\
        <select name="data['+x+'][description_id]" class="form-control">\
          <option value="">Select Description</option>';
          $.each(descriptions, function (key, val) {
            html += '<option value="'+key+'">'+val+'</option>';
          });
        html +='</select>\
      </span>\
      <span>\
        <select name="data['+x+'][image_id]" class="form-control">\
          <option value="">Select Image</option>';
          $.each(images, function (key, val) {
            html += '<option value="'+key+'">'+val+'</option>';
          });
        html +='</select>\
      </span>';
			html += '<span>\
        <input type="color" class="form-control p0" name="data['+x+'][background_color]" value="#842e2d">\
      </span>';
			if (isPhProductCategory) {
				html += '<span>\
					<input type="color" class="form-control p0" name="data['+x+'][background_color_second]" value="#FFFFFF">\
				</span>';
				html += '<span>\
					<input type="color" class="form-control p0" name="data['+x+'][background_color_third]" value="#FFFFFF">\
				</span>';
			}

			html += '<span>\
        <input type="color" name="data['+x+'][text_color]" class="form-control p0" value="#000000">\
      </span>\
      <span class="d-block text-center"><a href="" class="btn btn-md btn-danger delete-column"> <i\
            class="fa fa-trash"></i> </a></span>\
    </div>';
      $(".scrollmenu").append(html);
  });

  $(document).on('click','.delete-column',function(e){
    var _this = $(this);
    let id = $(this).attr('data-id');
    e.preventDefault();
    swal({
    title: "Are you sure?",
    text: "Your will not be able to recover this row!",
    type: "warning",
    showCancelButton: true,
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Yes, delete it!",
    closeOnConfirm: false
  },
  function(){
    if(id != undefined){
        $.ajax({
          type: "get",
          url: "/assay-template/column/delete/"+id,
          success: function (data, statusText, xhr) {
            _this.closest('div').remove();
            swal("Deleted!", "Your row has been deleted.", "success");
            reorder();
          },
          error: function(xhr, statusText, err) {
            swal("Failed!", err, "error");
          },
        })
  }else{
    _this.closest('div').remove();
    swal("Deleted!", "Your row has been deleted.", "success"); 
    reorder();
  }    
  });
  });

  $(function () {
    $("#sortable").sortable({
      items: "> div:gt(0)",
      cursor: "move",
      stop     : function(event,ui) { 
        reorder();
			},
			update:function(event,ui){ 
				swal("Reordered!", "The column is dragged to new position.", "success"); 
				reorder();
			},
		});
  });
	
  $(document).ready(function () {
    $('#formSaveColumns').on('submit', function (e) {
      e.preventDefault();
      var _this = $(this);
      var formData = new FormData($(this)[0]);

			$.ajax({
        type: "POST",
        url: "/assay-template/column/store/" + $("#templateId").val(),
        data: formData,
        processData: false,
        contentType: false,
        success: function (data, statusText, xhr) {
          let i = 0;
          $(".valueHtml").each(function() {
            if ($(this).find($('.assay-id')).length == 0 && data[i] != undefined) {
              $(this).find("label.cursor-move").append('<input type="hidden" class="assay-id" name="data['+i+'][id]" value="'+data[i]+'">')
            }
            i++;
          });
          for (let i = 0; i < data.length; i++) {
           
          }
          reorder();
          swal("Saved", "All columns saved successfully!", "success"); 
        },
        error: function(xhr, statusText, err) {
          swal("Failed!", err, "error");
        },
      })
    });
  })

  $(document).on('submit','#form',function(e){
    e.preventDefault();
    var _this = $(this);
    var formData = new FormData($(this)[0]);
    $.ajax({
      type: "POST",
      url: "/assay-template/manage/"+$("#assayTemplateId").val(),
      data: formData,
      processData: false,
      contentType: false,
      success: function(result){
        if (result.error != undefined) {
          $('.error-msg').html(result.error).removeClass('hidden');
        }else{
					location.reload();

          var data = result.data;

					const unitBase = data.units.filter((item) => item.id === data.unit_conversion_base);

          $("#dataType").html(data.master.name);
          $("#time").html(data.assay_time+ " Seconds");
          $("#unitConversionBase").html(unitBase[0].name);
          $("#label").html(data.assay_label);
          $('#editMeasure').modal('toggle');
          $('.error-msg').html('').addClass('hidden');
        }
      }
    });
  });
});

$(document).on('input', '.base-unit-input', function() {
	const baseVal = $(this).data("base");
	const columnVal = $(this).data("column");
	const inputVal = $(this).val();
	const columnClass = '.second-unit-' + columnVal;

	$.ajax({
		type: "GET",
		url: "/unit-conversions/list/" + baseVal,
		processData: false,
		contentType: false,
		success: function (data, statusText, xhr) {
			$(columnClass).removeClass('error');
			$(columnClass).addClass('error');
			$(columnClass).val();

			data.forEach(item => {
				const itemClass = 'second-unit-' + columnVal + '-' + item.unit_id_to;
				const existDiv = $('.second-unit').hasClass(itemClass);

				if (existDiv) {
					const multiplyValue = item.conversion_factor * inputVal;
          const finalMultiplyValue = parseFloat(multiplyValue.toFixed(6))

					$('.' + itemClass).removeClass('error');
					$('.' + itemClass).val(finalMultiplyValue);
				}
			})
		},
		error: function(xhr, statusText, err) {
			console.log(err);
		},
	})
});

