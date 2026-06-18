function addFeature() {
  const container = document.getElementById('features-container');
  const featureItem = document.createElement('div');
  featureItem.className = 'input-group mb-2 feature-item';
  featureItem.innerHTML = `
    <span class="input-group-text"><i class="lni lni-checkmark-circle"></i></span>
    <input type="text" class="form-control" name="features[]" placeholder="Enter feature">
    <button type="button" class="btn btn-outline-danger" onclick="removeFeature(this)">
      <i class="lni lni-trash"></i>
    </button>
  `;
  container.appendChild(featureItem);
  updateRemoveButtons();
}

function removeFeature(button) {
  button.closest('.feature-item').remove();
  updateRemoveButtons();
}

function updateRemoveButtons() {
  const items = document.querySelectorAll('.feature-item');
  items.forEach((item, index) => {
    const removeBtn = item.querySelector('.btn-outline-danger');
    if (items.length === 1) {
      removeBtn.style.display = 'none';
    } else {
      removeBtn.style.display = 'block';
    }
  });
}