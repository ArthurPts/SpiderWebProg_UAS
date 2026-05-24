$(document).ready(function() {

    $("button").click(function(){
        $(this).attr("disabled", true);

        var harga = $(this).closest('.isi').find('.harga').text();
        var nama = $(this).closest('.isi').find('.nama').text();

        var sub = parseInt($(".total").text());
        var tambahan = parseInt(harga);
        var total = tambahan + sub;
        
        $("#items").append('<p>'+ nama + ' (Rp. ' + harga + ') </p>');
        $(".total").html(total)
    });
});