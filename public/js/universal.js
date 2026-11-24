$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
});

function readIMG(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $("#previewIMG").attr("src", e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function readIMGOneToOne(input, number) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $("#previewIMG" + number).attr("src", e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    }
}
