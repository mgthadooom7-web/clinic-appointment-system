let menubar = document.querySelector('#menu-bars');
let navbar  = document.querySelector('.navbar');

menubar.onclick = () =>{
    menubar.classList.toggle('fa-times');
    navbar.classList.toggle('active')
}



function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function openEditAssignmentModal(id, title, description, dueDate) {

    document.getElementById('editAssignmentId').value = id;
    document.getElementById('editAssignmentTitle').value = title;
    document.getElementById('editAssignmentDescription').value = description;
    document.getElementById('editAssignmentDueDate').value = dueDate;

    openModal('editAssignmentModal');
}

function openEditLectureModal(id, title, description) {

    document.getElementById('editLectureId').value = id;
    document.getElementById('editLectureTitle').value = title;
    document.getElementById('editLectureDescription').value = description;

    openModal('editLectureModal');
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
