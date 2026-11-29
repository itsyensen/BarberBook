(function () {
  'use strict';

  const form = document.getElementById('booking-form');

  if (!form) {
    return;
  }

  const availabilityUrl = form.dataset.availabilityUrl || '';
  const barberSelect = document.getElementById('barber-select');
  const serviceSelect = document.getElementById('service-select');
  const hairstyleSelect = document.getElementById('hairstyle-select');
  const locationSelect = document.getElementById('location-select');
  const dateInput = document.getElementById('booking-date');
  const timeSelect = document.getElementById('time-select');

  const summaryBarberPhoto = document.getElementById('summary-barber-photo');
  const summaryBarberName = document.getElementById('summary-barber-name');
  const summaryBarberRole = document.getElementById('summary-barber-role');
  const summaryService = document.getElementById('summary-service');
  const summaryHairstyle = document.getElementById('summary-hairstyle');
  const summaryDate = document.getElementById('summary-date');
  const summaryTime = document.getElementById('summary-time');
  const summaryDuration = document.getElementById('summary-duration');
  const summaryLocation = document.getElementById('summary-location');
  const summaryPrice = document.getElementById('summary-price');

  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

  const formatRupiah = function (value) {
    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
  };

  const formatDuration = function (minutes) {
    const total = Number(minutes || 0);

    if (total < 60) {
      return total + ' menit';
    }

    const hours = Math.floor(total / 60);
    const rest = total % 60;

    return rest === 0 ? hours + ' jam' : hours + ' jam ' + rest + ' menit';
  };

  const formatDate = function (value) {
    if (!value) {
      return '-';
    }

    const parts = value.split('-');

    if (parts.length !== 3) {
      return value;
    }

    const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));

    return days[date.getDay()] + ', ' + date.getDate() + ' ' + months[date.getMonth()] + ' ' + date.getFullYear();
  };

  const selectedOption = function (select) {
    return select && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
  };

  const filterServicesByBarber = function () {
    if (!barberSelect || !serviceSelect) {
      return;
    }

    const barberId = barberSelect.value;
    let firstAvailable = null;

    Array.prototype.forEach.call(serviceSelect.options, function (option) {
      const barberIds = (option.dataset.barbers || '').split(',').filter(Boolean);
      const available = barberIds.indexOf(barberId) !== -1;

      option.disabled = !available;
      option.hidden = !available;

      if (available && firstAvailable === null) {
        firstAvailable = option;
      }
    });

    const current = selectedOption(serviceSelect);

    if ((!current || current.disabled) && firstAvailable) {
      serviceSelect.value = firstAvailable.value;
    }
  };

  const updateSummary = function () {
    const barberOption = selectedOption(barberSelect);
    const serviceOption = selectedOption(serviceSelect);
    const hairstyleOption = selectedOption(hairstyleSelect);
    const locationOption = selectedOption(locationSelect);

    if (barberOption && summaryBarberName) {
      summaryBarberName.textContent = barberOption.dataset.name || barberOption.textContent.trim();

      if (summaryBarberRole) {
        summaryBarberRole.textContent = barberOption.dataset.role || 'Barber';
      }

      if (summaryBarberPhoto && barberOption.dataset.photo) {
        summaryBarberPhoto.src = barberOption.dataset.photo;
      }
    }

    if (serviceOption && summaryService) {
      summaryService.textContent = serviceOption.dataset.name || serviceOption.textContent.trim();

      if (summaryPrice) {
        summaryPrice.textContent = formatRupiah(serviceOption.dataset.price);
      }

      if (summaryDuration) {
        summaryDuration.textContent = formatDuration(serviceOption.dataset.duration);
      }
    }

    if (hairstyleOption && summaryHairstyle) {
      summaryHairstyle.textContent = hairstyleOption.textContent.trim();
    }

    if (locationOption && summaryLocation) {
      summaryLocation.textContent = locationOption.textContent.trim();
    }

    if (summaryDate) {
      summaryDate.textContent = formatDate(dateInput ? dateInput.value : '');
    }

    if (summaryTime) {
      summaryTime.textContent = timeSelect && timeSelect.value !== '' ? timeSelect.value : 'Pilih jam';
    }
  };

  const setTimeLoading = function (message) {
    if (!timeSelect) {
      return;
    }

    timeSelect.innerHTML = '';

    const option = document.createElement('option');
    option.value = '';
    option.textContent = message;
    timeSelect.appendChild(option);
    timeSelect.disabled = true;
  };

  const renderSlots = function (data) {
    if (!timeSelect) {
      return;
    }

    const previous = timeSelect.value;
    const slots = Array.isArray(data.slots) ? data.slots : [];
    timeSelect.innerHTML = '';
    timeSelect.disabled = false;

    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = slots.length === 0 ? 'Tidak ada slot tersedia' : 'Pilih jam';
    timeSelect.appendChild(placeholder);

    let restored = false;

    slots.forEach(function (slot) {
      const option = document.createElement('option');
      option.value = slot.time;
      option.textContent = slot.time + ' - ' + slot.end + (slot.available ? '' : ' (terisi)');
      option.disabled = !slot.available;

      if (slot.available && slot.time === previous) {
        option.selected = true;
        restored = true;
      }

      timeSelect.appendChild(option);
    });

    if (!restored) {
      const firstAvailable = slots.find(function (slot) {
        return slot.available;
      });

      if (firstAvailable) {
        timeSelect.value = firstAvailable.time;
      }
    }

    updateSummary();
  };

  let requestCounter = 0;

  const loadAvailability = function () {
    if (!availabilityUrl || !barberSelect || !serviceSelect || !dateInput) {
      return;
    }

    if (barberSelect.value === '' || serviceSelect.value === '' || dateInput.value === '') {
      return;
    }

    const currentRequest = ++requestCounter;
    setTimeLoading('Memuat slot...');

    const params = new URLSearchParams({
      barber_id: barberSelect.value,
      service_id: serviceSelect.value,
      date: dateInput.value
    });

    fetch(availabilityUrl + '?' + params.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (response) {
        if (!response.ok) {
          throw new Error('Availability request failed');
        }

        return response.json();
      })
      .then(function (data) {
        if (currentRequest !== requestCounter) {
          return;
        }

        renderSlots(data);
      })
      .catch(function () {
        if (currentRequest !== requestCounter) {
          return;
        }

        setTimeLoading('Gagal memuat slot. Muat ulang halaman.');
      });
  };

  [barberSelect, serviceSelect, hairstyleSelect, locationSelect, dateInput, timeSelect].forEach(function (element) {
    if (!element) {
      return;
    }

    element.addEventListener('change', function () {
      if (element === barberSelect) {
        filterServicesByBarber();
      }

      updateSummary();

      if (element === barberSelect || element === serviceSelect || element === dateInput) {
        loadAvailability();
      }
    });
  });

  filterServicesByBarber();
  updateSummary();
})();
