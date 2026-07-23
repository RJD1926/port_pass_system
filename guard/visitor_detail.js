// endpoints
const API_GET_VISITOR = 'getVisitor.php';
const API_MARK_IN = 'markIn.php';
const API_MARK_OUT = 'markOut.php';

// read name from query string
const params = new URLSearchParams(window.location.search);
const visitorName = params.get('name') || '';

// elements
const elName = document.getElementById('visitor-name');
const elDuration = document.getElementById('visitor-duration');
const elDate = document.getElementById('visitor-date');
const elPurpose = document.getElementById('visitor-purpose');
const elId = document.getElementById('visitor-id');
const elContact = document.getElementById('visitor-contact');
const elStatus = document.getElementById('status-badge');
const elInTime = document.getElementById('in-time');
const elOutTime = document.getElementById('out-time');
const btnIn = document.getElementById('btn-in');
const btnOut = document.getElementById('btn-out');
const titleName = document.getElementById('title-name');

async function loadVisitorDetails() {
  if (!visitorName) {
    titleName.textContent = 'Visitor Pass Detail';
    return;
  }
  try {
    const res = await fetch(`${API_GET_VISITOR}?name=${encodeURIComponent(visitorName)}`);
    const data = await res.json();
    if (data.error) {
      titleName.textContent = 'Visitor not found';
      return;
    }

    titleName.textContent = `Visitor: ${data.name}`;
    elName.textContent = data.name || '';
    elDuration.textContent = data.duration || '';
    elDate.textContent = data.date ? (new Date(data.date)).toLocaleDateString() : '';
    elPurpose.textContent = data.purpose || '';
    elId.textContent = data.id_proof || '';
    elContact.textContent = data.contact || '';
    elStatus.textContent = data.status || '';
    elStatus.className = 'status ' + ((data.status || '').toLowerCase());

    elInTime.textContent = data.in_time ? (new Date(data.in_time)).toLocaleString() : '-';
    elOutTime.textContent = data.out_time ? (new Date(data.out_time)).toLocaleString() : '-';
  } catch (err) {
    console.error('Error loading visitor:', err);
  }
}

async function markIn() {
  if (!visitorName) return;
  try {
    const res = await fetch(`${API_MARK_IN}?name=${encodeURIComponent(visitorName)}`, { method: 'POST' });
    const data = await res.json();
    if (data.success) {
      elInTime.textContent = new Date(data.in_time).toLocaleString();
      alert('IN time recorded.');
    } else {
      alert('Failed to record IN time.');
    }
  } catch (err) {
    console.error(err);
    alert('Error recording IN time.');
  }
}

async function markOut() {
  if (!visitorName) return;
  try {
    const res = await fetch(`${API_MARK_OUT}?name=${encodeURIComponent(visitorName)}`, { method: 'POST' });
    const data = await res.json();
    if (data.success) {
      elOutTime.textContent = new Date(data.out_time).toLocaleString();
      alert('OUT time recorded.');
    } else {
      alert('Failed to record OUT time.');
    }
  } catch (err) {
    console.error(err);
    alert('Error recording OUT time.');
  }
}

btnIn.addEventListener('click', markIn);
btnOut.addEventListener('click', markOut);

document.addEventListener('DOMContentLoaded', loadVisitorDetails);
