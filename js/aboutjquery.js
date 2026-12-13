$(document).ready(function () {
    $("#myButton").on("click", function () {
        //get input as numbers
        let num1 = Number($("#num1").val());
        let num2 = Number($("#num2").val());
        //validations
        if (num1 === "" || num2 === "") {
            alert("Please enter both numbers");
        } else {
            //add them and get sum value
            let result = num1 + num2;
            console.log(result);
            //display result
            $("#num3").val(result);
        }
    });
});

$(document).ready(function () {
    let operator = "";

    $(".oprater-container input[name='operator']").on("change", function () {
        operator = $(this).val();

        $("#result").val(""); // Clear the result  when different operator is selected
        console.log("Operator selected: " + operator);
    });

    $("#calculateButton").on("click", function () {
        //get input as numbers
        let number1 = Number($("#number1").val());
        let number2 = Number($("#number2").val());
        //check if both numbers are entered and operator is selected
        if ($("#number1").val() === "" || $("#number2").val() === "") {
            alert("Please enter both numbers");
            return;
        }
        //check if operator is selected
        if (operator === "") {
            alert("Please select an operator");
            return;
        }
        //calculation based on selected operator
        let result;
        switch (operator) {
            case "+":
                result = number1 + number2;
                break;
            case "-":
                result = number1 - number2;
                break;
            case "*":
                result = number1 * number2;
                break;
            case "/":
                result = number1 / number2;
                break;
            case "%":
                result = number1 % number2;
                break;
            case "**":
                result = number1 ** number2;
                break;
        }
        console.log(result);
        //display result
        $("#result").val(result);
    });


});
$("#clearButton").on("click", function () {
    $("#result").val("");
});
//Page loads

$("#actionbtn").click(function () {
    let timerInterval;
    Swal.fire({
        title: "Auto close alert!",
        html: "I will close in <b></b> milliseconds.",
        timer: 2000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
            const timer = Swal.getPopup().querySelector("b");
            timerInterval = setInterval(() => {
                timer.textContent = `${Swal.getTimerLeft()}`;
            }, 100);
        },
        willClose: () => {
            clearInterval(timerInterval);
        }
    }).then((result) => {
        /* Read more about handling dismissals below */
        if (result.dismiss === Swal.DismissReason.timer) console.log("I was closed by the timer");

        let value = $("#ccard").attr("class");

        if (value == "card bg-danger mb-3 ms-5") {
            $("#ccard").attr("class", "card bg-success mb-3 ms-5");
        } else {
            $("#ccard").attr("class", "card bg-danger mb-3 ms-5");
        }
    });
});
//   ↓
//operator = ""
//  ↓
//User selects *
//  ↓
//operator = "*"
//  ↓
//User clicks Calculate
//  ↓
//Get number1 → 20
//  ↓
//Get number2 → 5
//  ↓
//Check numbers ✔
//↓
//Check operator ✔
// ↓
//switch(operator)
//  ↓
//case "*"
//  ↓
//20 * 5
//  ↓
//result = 100
//  ↓
//Display 100