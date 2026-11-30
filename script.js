$(document).ready(function() {

    $("#appForm").submit(function(event) {

        let phone = $("#phone").val();
        let course = $("input[name='courses[]']:checked").length;

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Enter a valid 10 digit phone number");
            event.preventDefault();
            return;
        }

        if (course === 0) {
            alert("Please select a course");
            event.preventDefault();
            return;
        }

        if (!confirm("Submit your application?")) {
            event.preventDefault();
        }
    });

});
