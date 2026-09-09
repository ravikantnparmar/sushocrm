<!-- Select Existing Company Modal -->
<div class="modal fade" id="selectCompanyModal" tabindex="-1" aria-labelledby="selectCompanyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="selectCompanyModalLabel">
          <i class="bi bi-building text-primary"></i> Select Existing Company
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="mb-3">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="company_modal_search" class="form-control border-start-0" 
                   placeholder="Search company by name, city, GST, or email..." autocomplete="off">
            <button type="button" class="btn btn-outline-secondary" onclick="loadCompanyModalList('')">
              <i class="bi bi-arrow-clockwise"></i> Reset
            </button>
          </div>
          <small class="text-muted mt-1 d-block">Select a company to automatically replicate its company information and saved addresses.</small>
        </div>

        <div id="company_modal_loading" class="text-center py-4 d-none">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="text-muted small mt-2 mb-0">Searching companies...</p>
        </div>

        <div id="company_modal_results" class="list-group">
          <!-- Populated by JavaScript -->
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <span class="text-muted small me-auto">Can't find your company? Close and simply type a new company name.</span>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<style>
.company-item-card {
  transition: all 0.15s ease-in-out;
  border-left: 3px solid transparent;
}
.company-item-card:hover {
  background-color: #f8fafc;
  border-left-color: #2563eb;
}
.company-autocomplete-item {
  cursor: pointer;
  padding: 8px 12px;
  border-bottom: 1px solid #f1f5f9;
  transition: background-color 0.15s;
}
.company-autocomplete-item:last-child {
  border-bottom: none;
}
.company-autocomplete-item:hover, .company-autocomplete-item.active {
  background-color: #eff6ff;
}
.saved-place-chip {
  cursor: pointer;
  transition: all 0.15s;
}
.saved-place-chip:hover {
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0,0,0,0.08);
}
</style>

<script>
// Company Selection & Saved Address Replication Handler
(function() {
  let companyDebounceTimer = null;
  let cachedCompanyAddresses = [];
  let currentSelectedCompany = null;

  // Global functions exposed to window
  window.openSelectCompanyModal = function() {
    const modalEl = document.getElementById('selectCompanyModal');
    if (!modalEl) return;
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    const searchInput = document.getElementById('company_modal_search');
    if (searchInput) {
      const currentVal = (document.getElementById('lead_company_name')?.value || '').trim();
      searchInput.value = currentVal;
      loadCompanyModalList(currentVal);
      setTimeout(() => searchInput.focus(), 300);
    }
  };

  window.loadCompanyModalList = function(term) {
    const resultsContainer = document.getElementById('company_modal_results');
    const loadingEl = document.getElementById('company_modal_loading');
    if (!resultsContainer) return;

    if (loadingEl) loadingEl.classList.remove('d-none');
    resultsContainer.innerHTML = '';

    fetch('search_company_ajax.php?action=search&q=' + encodeURIComponent(term || ''))
      .then(r => r.json())
      .then(data => {
        if (loadingEl) loadingEl.classList.add('d-none');
        if (data.status === 'success' && data.results && data.results.length > 0) {
          let html = '';
          data.results.forEach(comp => {
            const compJson = JSON.stringify(comp).replace(/"/g, '&quot;');
            const typeBadge = comp.company_type ? `<span class="badge bg-secondary-subtle text-secondary border py-1 px-2 me-1">${comp.company_type}</span>` : '';
            const statusBadge = comp.company_status ? `<span class="badge ${comp.company_status === 'Active' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'} border py-1 px-2 me-1">${comp.company_status}</span>` : '';
            const addrBadge = comp.address_count > 0 
              ? `<span class="badge bg-primary-subtle text-primary border py-1 px-2"><i class="bi bi-geo-alt-fill me-1"></i>${comp.address_count} Saved Place${comp.address_count !== 1 ? 's' : ''}</span>`
              : `<span class="badge bg-light text-muted border py-1 px-2">No Saved Places</span>`;
            const cityText = comp.city ? `<span class="text-muted"><i class="bi bi-geo-alt me-1"></i>${comp.city}</span>` : '';
            const gstText = comp.gst_number ? `<span class="text-muted ms-2">GST: <code>${comp.gst_number}</code></span>` : '';

            html += `
              <div class="list-group-item list-group-item-action company-item-card p-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                <div>
                  <div class="d-flex align-items-center flex-wrap gap-1 mb-1">
                    <h6 class="mb-0 fw-bold text-dark">${comp.company_name}</h6>
                    ${typeBadge}
                    ${statusBadge}
                    ${addrBadge}
                  </div>
                  <div class="small text-muted d-flex flex-wrap align-items-center">
                    ${cityText}
                    ${gstText}
                    ${comp.company_email ? `<span class="ms-2"><i class="bi bi-envelope me-1"></i>${comp.company_email}</span>` : ''}
                  </div>
                </div>
                <button type="button" class="btn btn-sm btn-primary flex-shrink-0" onclick="handleCompanySelectionFromModal(${compJson})">
                  <i class="bi bi-check2-circle me-1"></i>Select Company
                </button>
              </div>
            `;
          });
          resultsContainer.innerHTML = html;
        } else {
          resultsContainer.innerHTML = `
            <div class="text-center py-4 text-muted">
              <i class="bi bi-building-exclamation fs-2 text-muted d-block mb-2"></i>
              <p class="mb-1 fw-semibold">No existing company found matching "${term}".</p>
              <small>You can close this modal and create a new company by entering details directly.</small>
            </div>
          `;
        }
      })
      .catch(err => {
        if (loadingEl) loadingEl.classList.add('d-none');
        resultsContainer.innerHTML = `<div class="alert alert-danger py-2 small">Error loading companies: ${err.message}</div>`;
      });
  };

  window.handleCompanySelectionFromModal = function(company) {
    const modalEl = document.getElementById('selectCompanyModal');
    if (modalEl) {
      const modal = bootstrap.Modal.getInstance(modalEl);
      if (modal) modal.hide();
    }
    applySelectedCompany(company);
  };

  window.applySelectedCompany = function(company) {
    if (!company || !company.company_name) return;
    currentSelectedCompany = company;

    // 1. Fill Section 2: Company Information
    const compNameInput = document.getElementById('lead_company_name');
    if (compNameInput) compNameInput.value = company.company_name;

    const compTypeSel = document.querySelector('select[name="company_type"]');
    if (compTypeSel && company.company_type) compTypeSel.value = company.company_type;

    const compStatusSel = document.querySelector('select[name="company_status"]');
    if (compStatusSel && company.company_status) compStatusSel.value = company.company_status;

    const indTypeSel = document.querySelector('select[name="industry_type"]');
    if (indTypeSel && company.industry_type) indTypeSel.value = company.industry_type;

    const gstInput = document.querySelector('input[name="gst_number"]');
    if (gstInput && company.gst_number) gstInput.value = company.gst_number;

    const tinInput = document.querySelector('input[name="tin_number"]');
    if (tinInput && company.tin_number) tinInput.value = company.tin_number;

    const emailInput = document.querySelector('input[name="company_email"]');
    if (emailInput && company.company_email) emailInput.value = company.company_email;

    const websiteInput = document.querySelector('input[name="company_website"]');
    if (websiteInput && company.company_website) websiteInput.value = company.company_website;

    // Show indicator badge
    const indicator = document.getElementById('selected_company_indicator');
    const label = document.getElementById('selected_company_label');
    if (indicator && label) {
      label.textContent = company.company_name;
      indicator.classList.remove('d-none');
    }

    // Hide dropdown if open
    const dropdown = document.getElementById('company_autocomplete_dropdown');
    if (dropdown) dropdown.style.display = 'none';

    // 2. Fetch all saved addresses for this company
    fetch('search_company_ajax.php?action=details&company_name=' + encodeURIComponent(company.company_name))
      .then(r => r.json())
      .then(data => {
        if (data.status === 'success') {
          cachedCompanyAddresses = data.addresses || [];

          // 1. Default address replicated on address information automatically
          if (cachedCompanyAddresses.length > 0) {
            replicateAddressIntoCard(0, cachedCompanyAddresses[0]);
          }

          // 2. In case of addresses, show dropdown only below company name
          renderCompanySavedAddressDropdown(company.company_name, cachedCompanyAddresses);
        }
      })
      .catch(err => console.error('Error fetching company details:', err));
  };

  window.clearSelectedCompany = function() {
    currentSelectedCompany = null;
    cachedCompanyAddresses = [];

    const indicator = document.getElementById('selected_company_indicator');
    if (indicator) indicator.classList.add('d-none');

    const wrap = document.getElementById('company_saved_address_dropdown_wrap');
    if (wrap) {
      wrap.classList.add('d-none');
      const select = document.getElementById('company_saved_address_select');
      if (select) select.innerHTML = '';
    }
  };

  function renderCompanySavedAddressDropdown(companyName, addresses) {
    const wrap = document.getElementById('company_saved_address_dropdown_wrap');
    const select = document.getElementById('company_saved_address_select');
    if (!wrap || !select) return;

    if (!addresses || addresses.length === 0) {
      wrap.classList.add('d-none');
      select.innerHTML = '';
      return;
    }

    let html = '';
    addresses.forEach((addr, idx) => {
      const prefix = (idx === 0) ? 'Default Address: ' : `Saved Place #${idx + 1}: `;
      const text = `${prefix}${addr.address_type || 'Place'} - ${addr.short_location || addr.address_line1}`;
      html += `<option value="${idx}">${escapeHtml(text)}</option>`;
    });

    // Option to add new address
    html += `<option value="new">+ Add Another / New Address (Leave address form empty)</option>`;

    select.innerHTML = html;
    select.value = "0"; // Default address selected by default
    wrap.classList.remove('d-none');
  }

  function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
  }

  window.onSavedAddressDropdownChange = function(val) {
    if (val === 'new') {
      // User does not select any saved address to add a new address -> clear form
      clearAddressCard(0);
      const cards = document.querySelectorAll('.address-card');
      if (cards.length > 0) {
        cards[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        const line1 = cards[0].querySelector('.addr-line1');
        if (line1) setTimeout(() => line1.focus(), 200);
      }
    } else {
      const idx = parseInt(val, 10);
      if (!isNaN(idx) && cachedCompanyAddresses[idx]) {
        replicateAddressIntoCard(0, cachedCompanyAddresses[idx]);
        const cards = document.querySelectorAll('.address-card');
        if (cards.length > 0) {
          cards[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      }
    }
  };

  window.clearAddressCard = function(cardIndex = 0) {
    const cards = document.querySelectorAll('.address-card');
    if (!cards || cards.length <= cardIndex) return;
    const card = cards[cardIndex];

    const fields = ['.addr-line1', '.addr-line2', '.addr-area', '.addr-city', '.addr-pincode', '.addr-lat', '.addr-lng', '.addr-gcode', '.addr-gaddress', '.addr-glink', '.addr-gsearch'];
    fields.forEach(f => {
      const el = card.querySelector(f);
      if (el) el.value = '';
    });

    const stateSel = card.querySelector('.addr-state');
    if (stateSel) stateSel.value = '';

    const preview = card.querySelector('.addr-preview-container');
    if (preview) preview.classList.add('d-none');

    // Flash subtle reset highlight
    card.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
    card.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.2)';
    card.style.borderColor = '#10b981';
    setTimeout(() => {
      card.style.boxShadow = '';
      card.style.borderColor = '';
    }, 1000);
  };

  window.replicateAddressIntoCard = function(cardIndex, addr) {
    const cards = document.querySelectorAll('.address-card');
    if (!cards || cards.length <= cardIndex) return;

    const card = cards[cardIndex];

    const typeInput = card.querySelector('.address-type-input');
    if (typeInput && addr.address_type) typeInput.value = addr.address_type;

    const line1 = card.querySelector('.addr-line1');
    if (line1) line1.value = addr.address_line1 || '';

    const line2 = card.querySelector('.addr-line2');
    if (line2) line2.value = addr.address_line2 || '';

    const area = card.querySelector('.addr-area');
    if (area) area.value = addr.area || '';

    const city = card.querySelector('.addr-city');
    if (city) city.value = addr.city || '';

    const state = card.querySelector('.addr-state');
    if (state && addr.state) state.value = addr.state;

    const pincode = card.querySelector('.addr-pincode');
    if (pincode) pincode.value = addr.pincode || '';

    const lat = card.querySelector('.addr-lat');
    if (lat) lat.value = addr.lat || '';

    const lng = card.querySelector('.addr-lng');
    if (lng) lng.value = addr.lng || '';

    const gcode = card.querySelector('.addr-gcode');
    if (gcode) gcode.value = addr.google_location || '';

    const gaddr = card.querySelector('.addr-gaddress');
    if (gaddr) gaddr.value = addr.google_address || '';

    const glink = card.querySelector('.addr-glink');
    if (glink) glink.value = addr.google_maps_link || '';

    const gsearch = card.querySelector('.addr-gsearch');
    if (gsearch) gsearch.value = addr.google_address || addr.address_line1 || '';

    // Update map preview if coordinates or google address exist
    const preview = card.querySelector('.addr-preview-container');
    const previewText = card.querySelector('.addr-preview-text');
    const mapLink = card.querySelector('.addr-preview-map-link');
    const dirLink = card.querySelector('.addr-preview-dir-link');

    if (preview && (addr.google_address || addr.lat)) {
      preview.classList.remove('d-none');
      if (previewText) previewText.textContent = addr.google_address || (addr.lat + ', ' + addr.lng);
      if (mapLink && addr.google_maps_link) {
        mapLink.href = addr.google_maps_link;
        mapLink.classList.remove('d-none');
      }
      if (dirLink) {
        const dest = addr.lat && addr.lng ? `${addr.lat},${addr.lng}` : encodeURIComponent(addr.google_address || addr.address_line1);
        dirLink.href = 'https://www.google.com/maps/dir/?api=1&destination=' + dest;
      }
    }

    // Flash highlight on the card
    card.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
    card.style.boxShadow = '0 0 0 3px rgba(37, 99, 235, 0.3)';
    card.style.borderColor = '#2563eb';
    setTimeout(() => {
      card.style.boxShadow = '';
      card.style.borderColor = '';
    }, 1200);
  };

  // Facility to add another place address for the company
  window.addNewPlaceAddress = function() {
    if (typeof addAddress === 'function') {
      addAddress(false);
      const cards = document.querySelectorAll('.address-card');
      const newCard = cards[cards.length - 1];
      if (newCard) {
        newCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        const line1 = newCard.querySelector('.addr-line1');
        if (line1) setTimeout(() => line1.focus(), 200);

        // Flash highlight
        newCard.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
        newCard.style.boxShadow = '0 0 0 3px rgba(234, 88, 12, 0.3)';
        newCard.style.borderColor = '#ea580c';
        setTimeout(() => {
          newCard.style.boxShadow = '';
          newCard.style.borderColor = '';
        }, 1200);
      }
    }
  };

  // Setup input listeners on DOM ready
  document.addEventListener('DOMContentLoaded', function() {
    const compInput = document.getElementById('lead_company_name');
    const dropdown = document.getElementById('company_autocomplete_dropdown');
    const modalSearch = document.getElementById('company_modal_search');

    if (modalSearch) {
      modalSearch.addEventListener('input', function() {
        clearTimeout(companyDebounceTimer);
        const val = this.value.trim();
        companyDebounceTimer = setTimeout(() => {
          loadCompanyModalList(val);
        }, 300);
      });
    }

    if (compInput && dropdown) {
      compInput.addEventListener('input', function() {
        clearTimeout(companyDebounceTimer);
        const val = this.value.trim();
        if (val.length < 2) {
          dropdown.style.display = 'none';
          dropdown.innerHTML = '';
          return;
        }

        companyDebounceTimer = setTimeout(() => {
          fetch('search_company_ajax.php?action=search&q=' + encodeURIComponent(val))
            .then(r => r.json())
            .then(data => {
              dropdown.innerHTML = '';
              if (data.status === 'success' && data.results && data.results.length > 0) {
                data.results.forEach(comp => {
                  const div = document.createElement('div');
                  div.className = 'company-autocomplete-item';
                  const addrText = comp.address_count > 0 
                    ? `<span class="badge bg-primary-subtle text-primary border ms-1" style="font-size:9px;"><i class="bi bi-geo-alt-fill me-1"></i>${comp.address_count} Saved Place${comp.address_count !== 1 ? 's' : ''}</span>`
                    : '';
                  div.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                      <strong class="text-dark">${comp.company_name}</strong>
                      <div>${addrText}</div>
                    </div>
                    <div class="text-muted" style="font-size: 11px;">
                      ${comp.company_type || ''} ${comp.city ? '• ' + comp.city : ''} ${comp.gst_number ? '• GST: ' + comp.gst_number : ''}
                    </div>
                  `;
                  div.addEventListener('click', function() {
                    applySelectedCompany(comp);
                    dropdown.style.display = 'none';
                  });
                  dropdown.appendChild(div);
                });
                dropdown.style.display = 'block';
              } else {
                dropdown.style.display = 'none';
              }
            })
            .catch(() => {
              dropdown.style.display = 'none';
            });
        }, 250);
      });

      // Close dropdown on click outside
      document.addEventListener('click', function(e) {
        if (e.target !== compInput && !dropdown.contains(e.target)) {
          dropdown.style.display = 'none';
        }
      });

      // If company name is already populated (e.g. on Lead Edit), load saved places for toolbar
      const existingName = compInput.value.trim();
      if (existingName) {
        fetch('search_company_ajax.php?action=details&company_name=' + encodeURIComponent(existingName))
          .then(r => r.json())
          .then(data => {
            if (data.status === 'success' && data.addresses && data.addresses.length > 0) {
              cachedCompanyAddresses = data.addresses;
              renderCompanySavedAddressDropdown(existingName, data.addresses);
            }
          })
          .catch(() => {});
      }
    }
  });

})();
</script>
