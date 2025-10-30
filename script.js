document.addEventListener('DOMContentLoaded', () => {
  const addBtn = document.querySelector('.primary-button');
  const deleteBtn = document.querySelector('.delete-button');
  const editBtn = document.querySelector('.edit-button');

  const addForm = document.getElementById('addProductForm');
  const deleteForm = document.getElementById('deleteProductForm');
  const editForm = document.getElementById('editProductForm');

  function hideAllForms() {
    addForm.style.display = 'none';
    deleteForm.style.display = 'none';
    editForm.style.display = 'none';
  }

  hideAllForms();

  addBtn.addEventListener('click', () => {
    hideAllForms();
    addForm.style.display = 'block';
  });

  deleteBtn.addEventListener('click', () => {
    hideAllForms();
    deleteForm.style.display = 'block';
  });

  editBtn.addEventListener('click', () => {
    hideAllForms();
    editForm.style.display = 'block';
    });
});