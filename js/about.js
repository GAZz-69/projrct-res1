

document.getElementById("myButton").onclick = function () {
    
    //get input ass numbers
    let num1 = Number(document.getElementById("num1").value);
    let num2 = Number(document.getElementById("num2").value);
    //validations
    if (num1 == "" || num2 == "") {
        alert("Please enter both numbers");
        
    }else{
    //add them and get sum value
    let result = num1 + num2;
    console.log(result);
    //alert
    document.getElementById("num3").value = result;
    }
};

