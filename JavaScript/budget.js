function AddItem() {
    document.getElementById("AddItem").insertAdjacentHTML("beforeend", `
            <p>
                Item Name: <input type="text" name="itemName[]" />
                <span class="error-msg text-danger"></span>
            </p>




            <p>
                Item Cost: <input type="text" name="itemCost[]" />
                <span class="error-msg text-danger"></span>
            </p>




            <p>
                Item Quantity: <input type="text" name="itemQuantity[]" />
                <span class="error-msg text-danger"></span>
            </p>
            <hr />
    `);
}





function RemoveAllItems() {
    document.getElementById("AddItem").innerHTML = "";
}





function resetBudget() {
    RemoveAllItems();
    document.getElementById("totalBudget").innerHTML = "Total Budget: 0.00 OMR";
}





function validateAndCalculate() {

    var isValid = true;

    var names = document.getElementsByName("itemName[]");
    var costs = document.getElementsByName("itemCost[]");
    var quantities = document.getElementsByName("itemQuantity[]");

    var student = document.getElementById("student").checked;

    var total = 0;





    // Clear old errors
    var errors = document.getElementsByClassName("error-msg");

    for (var i = 0; i < errors.length; i++) {
        errors[i].innerHTML = "";
    }





    // Validate items
    for (var i = 0; i < names.length; i++) {

        var name = names[i].value.trim();
        var cost = costs[i].value.trim();
        var quantity = quantities[i].value.trim();





        if (!/^[a-zA-Z0-9\s\-]{2,40}$/.test(name)) {
            names[i].nextElementSibling.innerHTML = "Enter a valid item name.";
            isValid = false;
        }





        if (!/^\d+(\.\d{1,2})?$/.test(cost) || Number(cost) <= 0) {
            costs[i].nextElementSibling.innerHTML = "Enter a valid cost.";
            isValid = false;
        }





        if (!/^[1-9]\d*$/.test(quantity) || Number(quantity) > 100) {
            quantities[i].nextElementSibling.innerHTML = "Enter a quantity between 1 and 100.";
            isValid = false;
        }

        total += Number(cost) * Number(quantity);
    }





    // Check student discount
    if (isValid && student && total < 5) {
        alert("Student discount requires a minimum budget of 5 OMR.");
        isValid = false;
    }





    // Submit the form to PHP
    return isValid;
}
