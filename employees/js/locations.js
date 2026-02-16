
const API = 'https://psgc.cloud/api';

async function load(url) {
  const res = await fetch(url);
  return res.json();
}

// Load regions on modal open or page load
(async () => {
  const regions = await load(`${API}/regions`);
  region.innerHTML = `<option value="">Select Region</option>`;
  regions.forEach(r => {
    region.innerHTML += `<option value="${r.code}">${r.name}</option>`;
  });
})();

region.addEventListener('change', async () => {
  province.innerHTML = `<option value="">Loading...</option>`;
  city.innerHTML = barangay.innerHTML = '';

  const data = await load(`${API}/regions/${region.value}/provinces`);
  province.innerHTML = `<option value="">Select Province</option>`;
  data.forEach(p => {
    province.innerHTML += `<option value="${p.code}">${p.name}</option>`;
  });
});

province.addEventListener('change', async () => {
  city.innerHTML = `<option value="">Loading...</option>`;
  barangay.innerHTML = '';

  const data = await load(`${API}/provinces/${province.value}/cities-municipalities`);
  city.innerHTML = `<option value="">Select City</option>`;
  data.forEach(c => {
    city.innerHTML += `<option value="${c.code}">${c.name}</option>`;
  });
});

city.addEventListener('change', async () => {
  barangay.innerHTML = `<option value="">Loading...</option>`;

  const data = await load(`${API}/cities-municipalities/${city.value}/barangays`);
  barangay.innerHTML = `<option value="">Select Barangay</option>`;
  data.forEach(b => {
    barangay.innerHTML += `<option value="${b.code}">${b.name}</option>`;
  });
});
