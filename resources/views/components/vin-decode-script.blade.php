<script>
async function decodeVin() {
    const vin = document.getElementById('vin').value.trim().toUpperCase();
    const status = document.getElementById('vinDecodeStatus');
    const btn = document.getElementById('vinDecodeBtn');
    if (vin.length !== 17) {
        status.style.color = '#dc2626';
        status.textContent = 'VIN must be 17 characters.';
        return;
    }
    status.style.color = '#64748b';
    status.textContent = 'Searching VIN via NHTSA vPIC...';
    btn.disabled = true;
    try {
        const res = await fetch(`https://vpic.nhtsa.dot.gov/api/vehicles/decodevinvaluesextended/${vin}?format=json`);
        const data = await res.json();
        const r = data.Results && data.Results[0];
        if (!r || r.ErrorCode !== '0') {
            status.style.color = '#dc2626';
            status.textContent = 'Could not find VIN: ' + (r?.ErrorText || 'Unknown error');
            btn.disabled = false;
            return;
        }
        if (r.Make) document.getElementById('vehicle_make').value = r.Make;
        if (r.Model) document.getElementById('vehicle_model').value = r.Model;
        if (r.ModelYear) document.getElementById('vehicle_year').value = r.ModelYear;

        const extras = [];
        if (r.BodyClass) extras.push('Body: ' + r.BodyClass);
        if (r.VehicleType) extras.push('Type: ' + r.VehicleType);
        if (r.DriveType) extras.push('Drive: ' + r.DriveType);
        if (r.EngineCylinders) extras.push('Cyl: ' + r.EngineCylinders);
        if (r.FuelTypePrimary) extras.push('Fuel: ' + r.FuelTypePrimary);
        if (r.GVWR) extras.push('GVWR: ' + r.GVWR);
        if (r.PlantCountry) extras.push('Made in: ' + r.PlantCountry);
        const extraField = document.getElementById('vehicle_vin_extra');
        if (extraField) extraField.value = extras.join(' | ');

        status.style.color = '#16a34a';
        status.textContent = 'Vehicle found — make/model/year filled in. (Color not provided by NHTSA, please enter manually.)';
    } catch (e) {
        status.style.color = '#dc2626';
        status.textContent = 'Error searching VIN: ' + e.message;
    }
    btn.disabled = false;
}
</script>
