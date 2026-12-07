let classSelect = document.getElementById("classSelect");
let studentSelect = document.getElementById("studentSelect");
let result = document.getElementById("result");

function getAverage(grades) {
    if (grades.length === 0) return 0;

    let sum = 0;
    for (let i = 0; i < grades.length; i++) {
        sum += Number(grades[i]);
    }

    return Math.round((sum / grades.length + Number.EPSILON) * 100) / 100;
}

classSelect.addEventListener("change", () => {
    studentSelect.innerHTML = `<option value="">Select a student!</option>`;
    if (classSelect.value === "") return;
    
    fetch(`ajax.php?action=getStudents&class=${encodeURIComponent(classSelect.value)}`)
        .then(response => response.json())
        .then(students => {
            students.forEach(student => {
                let studentName = Object.keys(student)[0]; 
                studentSelect.innerHTML += `<option value="${studentName}">${studentName}</option>`;
        });
        //console.log(classSelect.value);
    });
});

studentSelect.addEventListener("change", () => {
    if (!classSelect.value || !studentSelect.value) {
        result.innerHTML = "";
        return;
    }

    fetch(`ajax.php?action=getGrades&class=${encodeURIComponent(classSelect.value)}&student=${encodeURIComponent(studentSelect.value)}`)
        .then(response => response.json())
        .then(data => {
            let allGrades = [];

            let out = `The chosen student was: ${classSelect.value} | ${studentSelect.value} (${data.gender})<br>`;
        
            data.grades.forEach(subjectObj => {
                const [subject, subjectGrades] = Object.entries(subjectObj)[0];
        
                allGrades = allGrades.concat(subjectGrades);
        
                out += `${capitalize(subject)}: ${subjectGrades.join(", ")} | Average: ${getAverage(subjectGrades)}<br>`;
            });
        
            out += `<strong>Overall average: ${getAverage(allGrades)}</strong>`;
        
            result.innerHTML = out;
        })
        .catch(error => console.error("Error:", error));
});