let students = [];
let idCounter = 1;

let nameInput = document.getElementById("name");
let ageInput = document.getElementById("age");
let addBtn = document.getElementById("addBtn");
let tableBody = document.querySelector("#studentTable tbody");

let nameError = document.getElementById("nameError");
let ageError = document.getElementById("ageError");

addBtn.addEventListener("click", () => {
  let name = nameInput.value.trim();
  let age = parseInt(ageInput.value);

  let valid = true;

  if (!name) {
    nameError.innerText = "Student Name is Required";
    valid = false;
  } else if (name.length <= 3) { 
    nameError.innerText = "Name length must be greater than 3";
    valid = false;
  } else {
    nameError.innerText = "";
  }

  if (!age) {
    ageError.innerText = "Age is Required";
    valid = false;
  } else if (age <= 18) {
    ageError.innerText = "Age must be greater than 18";
    valid = false;
  } else {
    ageError.innerText = "";
  }

  if (!valid) return;

  let student = { id: idCounter++, name, age };
  students.push(student);

  Table();

  nameInput.value = "";
  ageInput.value = "";
});

function Table() {
  tableBody.innerHTML = "";
  students.forEach((st) => {
    let row = document.createElement("tr");

    row.innerHTML = `
      <td>${st.id}</td>
      <td>${st.name}</td>
      <td>${st.age}</td>
      <td><a onclick="deleteStudent(${st.id})">delete Student</a></td>
    `;

    tableBody.appendChild(row);
  });
}

function deleteStudent(id) {
  students = students.filter((st) => st.id !== id);
  Table();
}