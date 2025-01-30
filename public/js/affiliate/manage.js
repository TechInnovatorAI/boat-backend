$(document).on('submit','#form',function(e){
  e.preventDefault();
  var _this = $(this);
  var formData = new FormData($(this)[0]);
  $.ajax({
    type: "POST",
    url: "/affiliate/manage/"+$("#affiliateId").val(),
    data: formData,
    processData: false,
    contentType: false,
    success: function(result){
      if (result.error != undefined) {
        $('.error-msg').html(result.error).removeClass('hidden');
      }else{
        var data = result.data;
        $("#affiliateName").html(data.name);
        $('#editAffiliate').modal('toggle');
        $('.error-msg').html('').addClass('hidden');
      }
    }
  });
});

$(document).on('click','.affiliate-approve',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/affiliate/approve/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});

$(document).on('click','.affiliate-unapprove',function(e){
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    type: "get",
    url: "/affiliate/unapprove/"+_this.attr('data-id'),
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});

$(".affiliate-edit").click(function () {
  $(this).hide();
  $(".affiliate-save").show();
  $(".affiliate-cancel").show();

  $("#affiliateName").hide();
  $("#affiliateNameInput").show();

  $(".region-check").css("pointer-events","auto");
  $(".subregion-check").css("pointer-events","auto");
  $(".country-box").css("pointer-events","auto");
  $(".affiliates-countries-list").css('background-color', 'transparent');
})

$(".affiliate-cancel").click(function () {
  $(this).hide();
  $(".affiliate-save").hide();
  $(".affiliate-edit").show();

  $("#affiliateName").show();
  $("#affiliateNameInput").hide();

  $(".region-check").css("pointer-events","none");
  $(".subregion-check").css("pointer-events","none");
  $(".country-box").css("pointer-events","none");
  $(".affiliates-countries-list").css('background-color', '#f5f5f5');
})

$(".country-box").click(function () {
  const classArr = $(this).attr("class").split(/\s+/);
  
  const classRegionName = classArr.filter(item => item.includes('region-subregion-country-no-'));
  const lastRegionCharacter = classRegionName[0].split("-")[4];

  const classSubregionName = classArr.filter(item => item.includes('only-subregion-country-no-'));
  const lastSubregionCharacter = classSubregionName[0].split("-")[4];

  if ($(this).hasClass('country-box-select')) {
    $(this).removeClass('country-box-select');

    // region check
    $(".region-check.region-no-" + lastRegionCharacter).removeClass('fa-check-circle');
    $(".region-check.region-no-" + lastRegionCharacter).addClass('fa-circle-thin');

    // subregion check
    $(".subregion-check.only-subregion-no-" + lastSubregionCharacter).addClass('fa-circle-thin');
    $(".subregion-check.only-subregion-no-" + lastSubregionCharacter).removeClass('fa-check-circle');
  } else {
    $(this).addClass('country-box-select');

    // subregion check
    if ($(".country-box.only-subregion-country-no-" + lastSubregionCharacter).length === $(".country-box.country-box-select.only-subregion-country-no-" + lastSubregionCharacter).length) {
      $(".subregion-check.only-subregion-no-" + lastSubregionCharacter).removeClass('fa-circle-thin');
      $(".subregion-check.only-subregion-no-" + lastSubregionCharacter).addClass('fa-check-circle');
    }

    // region check
    if ($(".subregion-check.region-subregion-no-" + lastRegionCharacter).length === $(".subregion-check.fa-check-circle.region-subregion-no-" + lastRegionCharacter).length) {
      $(".region-check.region-no-" + lastRegionCharacter).removeClass('fa-circle-thin');
      $(".region-check.region-no-" + lastRegionCharacter).addClass('fa-check-circle');
    }
  }
});

$(".region-check").click(function () {
  const classArr = $(this).attr("class").split(/\s+/);
  const className = classArr.filter(item => item.includes('region-no-'));
  const lastCharacter = className[0].split("-")[2];

  if ($(this).hasClass('fa-circle-thin')) {
    $(this).removeClass('fa-circle-thin');
    $(this).addClass('fa-check-circle');

    // subregion check
    $(".subregion-check.region-subregion-no-" + lastCharacter).removeClass('fa-circle-thin');
    $(".subregion-check.region-subregion-no-" + lastCharacter).addClass('fa-check-circle');

    // country check
    $(".country-check.region-subregion-country-no-" + lastCharacter).addClass('country-box-select');
  } else {
    $(this).removeClass('fa-check-circle');
    $(this).addClass('fa-circle-thin');

    // subregion check
    $(".subregion-check.region-subregion-no-" + lastCharacter).removeClass('fa-check-circle');
    $(".subregion-check.region-subregion-no-" + lastCharacter).addClass('fa-circle-thin');

    // country check
    $(".country-check.region-subregion-country-no-" + lastCharacter).removeClass('country-box-select');
  }
});

$(".subregion-check").click(function () {
  const classArr = $(this).attr("class").split(/\s+/);
  const className = classArr.filter(item => item.includes('only-subregion-no-'));
  const lastCharacter = className[0].split("-")[3];

  const classRegionName = classArr.filter(item => item.includes('region-subregion-no-'));
  const lastRegionCharacter = classRegionName[0].split("-")[3];
  
  if ($(this).hasClass('fa-circle-thin')) {
    $(this).removeClass('fa-circle-thin');
    $(this).addClass('fa-check-circle');

    // region check
    if ($(".subregion-check.region-subregion-no-" + lastRegionCharacter).length === $(".subregion-check.fa-check-circle.region-subregion-no-" + lastRegionCharacter).length) {
      $(".region-check.region-no-" + lastRegionCharacter).removeClass('fa-circle-thin');
      $(".region-check.region-no-" + lastRegionCharacter).addClass('fa-check-circle');
    }

    // country check
    $(".country-check.only-subregion-country-no-" + lastCharacter).addClass('country-box-select');
  } else {
    $(this).removeClass('fa-check-circle');
    $(this).addClass('fa-circle-thin');

    // region check
    $(".region-check.region-no-" + lastRegionCharacter).removeClass('fa-check-circle');
    $(".region-check.region-no-" + lastRegionCharacter).addClass('fa-circle-thin');

    // country check
    $(".country-check.only-subregion-country-no-" + lastCharacter).removeClass('country-box-select');
  }
});


$(document).on('click','.affiliate-save',function(e){
  const all = $(".country-check.country-box-select").map(function() {
    const classArr = $(this).attr("class").split(/\s+/);
    const className = classArr.filter(item => item.includes('only-country-'));
    const lastCharacter = className[0].split("-")[2];

    return lastCharacter;
  }).get();

  const formData = { name: $("#affiliateNameInput input").val(), countryIds: all };

  if (!all.length) {
    alert('You should select at least one country');
    return;
  }
  
  e.preventDefault();
  var _this = $(this);
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "POST",
    url: "/affiliate/manage/"+_this.attr('data-id'),
    data: JSON.stringify(formData),
    processData: false,
		contentType: 'application/json',
    success: function(result){
      if (result.status==true) {
        window.location.reload();
      }
    }
  });
});