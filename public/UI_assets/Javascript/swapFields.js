
var dropdownSpecialty;
var addNewSpecialty;
var dropdownDepartment;
var addNewDepartment;
var docSection;
var docSectionHeader;
var creditG;
var debitG;
var incomeG;
var creditGHeader;
var debitGHeader;
var incomeGHeader;

function showSpecialtyDropdown() {

    document.getElementById("dropdownSpecialty").style.display = "grid";
    document.getElementById("addNewSpecialty").style.display = "none";
    document.getElementById("specialty").disabled = false;
    document.getElementById("specialtyText").disabled = true;

}

function showSpecialtyInput() {

    document.getElementById("dropdownSpecialty").style.display = "none";
    document.getElementById("addNewSpecialty").style.display = "grid";
    document.getElementById("specialty").disabled = true;
    document.getElementById("specialtyText").disabled = false;

}

function showDepartmentDropdown() {

    document.getElementById("dropdownDepartment").style.display = "grid";
    document.getElementById("addNewDepartment").style.display = "none";
    document.getElementById("department").disabled = false;
    document.getElementById("departmentText").disabled = true;

}

function showDepartmentInput() {

    document.getElementById("dropdownDepartment").style.display = "none";
    document.getElementById("addNewDepartment").style.display = "grid";
    document.getElementById("department").disabled = true;
    document.getElementById("departmentText").disabled = false;

}

function extraDocForm() {

    docSection = document.getElementById("docSection");
    docSectionHeader = document.getElementById("docSectionHeader");
    docSection.style.display = "grid";
    docSectionHeader.style.display = "block";

}

function normalForm() {

    docSection = document.getElementById("docSection");
    docSectionHeader = document.getElementById("docSectionHeader");
    docSection.style.display = "none";
    docSectionHeader.style.display = "none";

}

function onChange(value) {

    if(value==="doctors"){
        docSection = document.getElementById("docSection");
        docSectionHeader = document.getElementById("docSectionHeader");
        docSection.style.display = "grid";
        docSectionHeader.style.display = "block";
    }else{
        docSection = document.getElementById("docSection");
        docSectionHeader = document.getElementById("docSectionHeader");
        docSection.style.display = "none";
        docSectionHeader.style.display = "none";
    }

}


function creditGraph() {

    creditG = document.getElementById("creditG");
    debitG = document.getElementById("debitG");
    incomeG = document.getElementById("incomeG");
    creditG.style.display = "grid";
    debitG.style.display = "none";
    incomeG.style.display = "none";

    creditGHeader = document.getElementById("creditGHeader");
    debitGHeader = document.getElementById("debitGHeader");
    incomeGHeader = document.getElementById("incomeGHeader");
    creditGHeader.style.display = "grid";
    debitGHeader.style.display = "none";
    incomeGHeader.style.display = "none";

}

function debitGraph() {

    creditG = document.getElementById("creditG");
    debitG = document.getElementById("debitG");
    incomeG = document.getElementById("incomeG");
    creditG.style.display = "none";
    debitG.style.display = "grid";
    incomeG.style.display = "none";

    creditGHeader = document.getElementById("creditGHeader");
    debitGHeader = document.getElementById("debitGHeader");
    incomeGHeader = document.getElementById("incomeGHeader");
    creditGHeader.style.display = "none";
    debitGHeader.style.display = "grid";
    incomeGHeader.style.display = "none";

}

function incomeGraph() {

    creditG = document.getElementById("creditG");
    debitG = document.getElementById("debitG");
    incomeG = document.getElementById("incomeG");
    creditG.style.display = "none";
    debitG.style.display = "none";
    incomeG.style.display = "grid";

    creditGHeader = document.getElementById("creditGHeader");
    debitGHeader = document.getElementById("debitGHeader");
    incomeGHeader = document.getElementById("incomeGHeader");
    creditGHeader.style.display = "none";
    debitGHeader.style.display = "none";
    incomeGHeader.style.display = "grid";

}

