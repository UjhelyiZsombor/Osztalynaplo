const classSelect = document.querySelector('#class');
const out = document.querySelector('#out');

function loadStudents(className) {
    if (className === '') {
        out.innerHTML = '';
        return;
    }

    fetch(`ajax.php?class=${className}`)
        .then(response => response.json())
        .then(students => {
            out.innerHTML = '';

            students.forEach(student => {
                const p = document.createElement('p');
                p.className = 'student';
                p.textContent = `${student.lastname} ${student.firstname} (${student.class}) => ${student.avg}`;

                const details = document.createElement('div');
                details.className = 'details';
                details.hidden = true;

            for (const subject in student.grades) {
                const line = document.createElement('div');
                line.textContent = `${subject}: ${student.grades[subject]} => ${student.avgClass[subject]}`;
                details.appendChild(line);
              }

                p.addEventListener('click', () => {
                    details.hidden = !details.hidden;
                });

                out.appendChild(p);
                out.appendChild(details);
            });
        });
}

classSelect.addEventListener('change', () => {
    loadStudents(classSelect.value);
});

document.querySelectorAll('nav a').forEach(link => {
    link.addEventListener('click', () => {
        classSelect.value = link.dataset.class;
        loadStudents(link.dataset.class);
    });
});

const statOut = document.querySelector('#statOut');

statOut.hidden = true;

document.getElementById('stat').addEventListener('click', () => {
    out.hidden = true;
    classSelect.hidden = true;
    statOut.hidden = false;
});

document.querySelectorAll('nav a[data-class]').forEach(link => {
    link.addEventListener('click', () => {  
        out.hidden = false;
        classSelect.hidden = false;
        statOut.hidden = true;

        classSelect.value = link.dataset.class;
        loadStudents(link.dataset.class);
    });
});