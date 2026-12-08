form ="";
function AddItem() {
    form += `<p>
                Item Name: <input type="text" name="itemName" required>
            </p>




            <p>
                Item cost (OMR): <input type="number" name="itemCost" required>
            </p>





            <p>
                Item Quantity (units): <input type="number" name="itemQuantity" required>
            </p><hr>`
    document.getElementById("AddItem").innerHTML = form;
}

function RemoveAllItems() {
    if (form == "") {return;}
    form = "";
    document.getElementById("AddItem").innerHTML = form;}

function calculateBudget() {
    var dom = document.getElementById("budgetForm");
    var costs = [];
    var quantities = [];

    // Collect all itemCost and itemQuantity inputs from the form's elements array
    for (var i = 0; i < dom.elements.length; i++) {
        var el = dom.elements[i];
        if (el.name == "itemCost") {
            costs.push(parseFloat(el.value));
        } else if (el.name == "itemQuantity") {
            quantities.push(parseFloat(el.value));
        }
    }

    var total = 0;

    // Calculate sum while skipping any observation with negative cost or quantity
    for (var j = 0; j < costs.length; j++) {
        var cost = costs[j];
        var quantity = quantities[j];

        if (isNaN(cost) || isNaN(quantity) || cost < 0 || quantity < 0) {
            continue;
        }

        total += cost * quantity;
    }

    // Check if the student checkbox is checked
    var isStudent = false;
    if (dom.student) {
        if (dom.student.length) {
            // Implicit array if multiple inputs share the name "student"
            for (var k = 0; k < dom.student.length; k++) {
                if (dom.student[k].checked) {
                    isStudent = true;
                    break;
                }
            }
        } else {
            // Single checkbox element
            isStudent = dom.student.checked;
        }
    }

    // Apply 20% student discount
    if (isStudent) {
        total = total * 0.80;
    }

    // Update the HTML content
    document.getElementById("totalBudget").innerHTML = "Total Budget: " + total.toFixed(2) + " OMR";

    // Return false to keep the form active and prevent page reload
    return false;
}

function resetBudget() {
    document.getElementById("totalBudget").innerHTML = "Total Budget: 0.00 OMR";
}

function validateAndCalculate() {
    let isValid = true;

    // 1. Clear any old error messages
    let errorSpans = document.getElementsByClassName("error-msg");
    for (let i = 0; i < errorSpans.length; i++) {
        errorSpans[i].innerHTML = "";
    }

    // Grab all item inputs (works whether there is 1 item or multiple added items)
    let names = document.getElementsByName("itemName");
    let costs = document.getElementsByName("itemCost");
    let quantities = document.getElementsByName("itemQuantity");
    let isStudent = document.getElementById("student").checked;

    // Regular Expressions
    let namePattern = /^[a-zA-Z0-9\s\-]{2,40}$/;  // Letters, numbers, spaces, hyphens (2-40 chars)
    let costPattern = /^\d+(\.\d{1,2})?$/;       // Valid decimal price (e.g., 10 or 10.50)
    let qtyPattern = /^[1-9]\d*$/;                // Positive whole integer only

    let runningTotal = 0;

    for (let i = 0; i < names.length; i++) {
        let nameVal = names[i].value.trim();
        let costVal = costs[i].value.trim();
        let qtyVal = quantities[i].value.trim();

        // Find the <span> right next to each input (if it exists)
        let nameErr = names[i].nextElementSibling;
        let costErr = costs[i].nextElementSibling;
        let qtyErr = quantities[i].nextElementSibling;

        // A. Required + Regex + Length Check (Item Name)
        if (nameVal === "") {
            if (nameErr) nameErr.innerHTML = " Item name is required.";
            isValid = false;
        } else if (!namePattern.test(nameVal)) {
            if (nameErr) nameErr.innerHTML = " Must be 2–40 letters or numbers only.";
            isValid = false;
        }

        // B. Required + Regex + Range Check (Item Cost)
        let numericCost = parseFloat(costVal);
        if (costVal === "") {
            if (costErr) costErr.innerHTML = " Item cost is required.";
            isValid = false;
        } else if (!costPattern.test(costVal) || numericCost <= 0) {
            if (costErr) costErr.innerHTML = " Enter a valid price greater than 0.";
            isValid = false;
        }

        // C. Required + Regex + Range Check (Item Quantity)
        let numericQty = parseInt(qtyVal, 10);
        if (qtyVal === "") {
            if (qtyErr) qtyErr.innerHTML = " Quantity is required.";
            isValid = false;
        } else if (!qtyPattern.test(qtyVal) || numericQty < 1 || numericQty > 100) {
            if (qtyErr) qtyErr.innerHTML = " Enter a whole number between 1 and 100.";
            isValid = false;
        }

        if (!isNaN(numericCost) && !isNaN(numericQty)) {
            runningTotal += numericCost * numericQty;
        }
    }

    // D. Logical Validation: Student discount requires a minimum total of 5.00 OMR
    if (isValid && isStudent && runningTotal < 5.0) {
        alert("Student 20% discount only applies to budgets of 5.00 OMR or more.");
        isValid = false;
    }

    // If all checks pass, run your existing calculation function
    if (isValid) {
        calculateBudget();
    }

    // Always return false so the page does not reload/submit to a server
    return false;
}
