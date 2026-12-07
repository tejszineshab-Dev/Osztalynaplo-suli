let statsSelect = document.getElementById("statsSelect");
let result = document.getElementById("result");

let classesData = {};

fetch("ajax.php?action=getAll")
  .then(response => response.json())
  .then(data => {
    classesData = data;
    console.log(classesData);
    console.log(classesData["11a"]);
  })
  .catch(error => console.error(`Hiba: ${error}`));

function getAverage(grades) {
    let sum = 0;
    for (let i = 0; i < grades.length; i++) {
        sum += grades[i];
    }
    let avg = sum/grades.length
    return Math.round((avg + Number.EPSILON) * 100) / 100;
}

statsSelect.addEventListener("change", () => {
    result.innerHTML = ``;
    console.log(statsSelect.value);
    if (statsSelect.value === "") return;
    else if (statsSelect.value == "bestStudentInSchool") {
        
    }
    else if (statsSelect.value == "bestStudentInEachClass") {
        
    }
    else if (statsSelect.value == "bestClassInTheSchool") {
        
    }
    else if (statsSelect.value == "averageOfGradesInEachClass") {
        
    }
    else if (statsSelect.value == "averageOfGradesInTheSchool") {
        
    }
    else if (statsSelect.value == "averageOfGradesInEachClass") {
        
    }
});