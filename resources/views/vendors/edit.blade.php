@extends('layouts.app')

@section('content')
    
    <!-- Page Content Area -->
    <div class="flex-1 overflow-y-auto p-5 md:p-8 scrollbar-hide">
      
      <div class="max-w-5xl mx-auto">
        
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
          <div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground mb-1">Edit Vendor</h1>
            <p class="text-secondary text-sm md:text-base">Update vendor profile information.</p>
          </div>
          <a href="{{ route('vendors.index') }}" class="flex items-center justify-center gap-2 px-5 py-2.5 ring-1 ring-border hover:ring-primary rounded-2xl text-foreground font-semibold transition-all duration-300 cursor-pointer bg-white w-fit">
            <i data-lucide="arrow-left" class="size-5"></i>
            <span>Back to List</span>
          </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl border border-border shadow-sm overflow-hidden">
          
          <form id="editVendorForm" action="{{ route('vendors.update', $vendor->id) }}" method="POST" class="p-6 md:p-8 flex flex-col gap-8">
            @csrf
            @method('PUT')
            
            <!-- Section 1: Basic Information -->
            <div>
              <h3 class="text-lg font-bold text-foreground mb-4 flex items-center gap-2">
                <i data-lucide="info" class="size-5 text-primary"></i>
                Basic Information
              </h3>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Vendor Name -->
                <div class="flex flex-col gap-2 md:col-span-2">
                  <label for="vendorName" class="text-sm font-medium text-foreground">Vendor Name <span class="text-error">*</span></label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                    <i data-lucide="building-2" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="text" 
                      id="vendorName" 
                      name="name" 
                      required 
                      placeholder="e.g., PT ABC Supplies" 
                      value="{{ old('name', $vendor->name) }}"
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">
                  </div>
                  @error('name')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Vendor Code -->
                <div class="flex flex-col gap-2">
                  <label for="vendorCode" class="text-sm font-medium text-foreground">Vendor Code</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                    <i data-lucide="hash" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="text" 
                      id="vendorCode" 
                      name="vendor_code" 
                      placeholder="VDR-0001" 
                      value="{{ old('vendor_code', $vendor->vendor_code) }}"
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">
                  </div>
                  @error('vendor_code')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Status -->
                <div class="flex flex-col gap-2">
                  <label for="vendorStatus" class="text-sm font-medium text-foreground">Status</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white relative flex items-center gap-2">
                    <i data-lucide="activity" class="size-5 text-secondary shrink-0"></i>
                    <select id="vendorStatus" name="status" class="w-full bg-transparent outline-none font-medium text-foreground pr-8">
                      <option value="">Select Status</option>
                      <option value="Draft" {{ old('status', $vendor->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                      <option value="Registered" {{ old('status', $vendor->status) == 'Registered' ? 'selected' : '' }}>Registered</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 size-5 text-secondary pointer-events-none"></i>
                  </div>
                  @error('status')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Contact Name -->
                <div class="flex flex-col gap-2">
                  <label for="contactName" class="text-sm font-medium text-foreground">Contact Person</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                    <i data-lucide="user" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="text" 
                      id="contactName" 
                      name="contact_name" 
                      placeholder="Contact person name" 
                      value="{{ old('contact_name', $vendor->contact_name) }}"
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">
                  </div>
                  @error('contact_name')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Contact Email -->
                <div class="flex flex-col gap-2">
                  <label for="vendorEmail" class="text-sm font-medium text-foreground">Email Address</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                    <i data-lucide="mail" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="email" 
                      id="vendorEmail" 
                      name="contact_email" 
                      placeholder="contact@vendor.com" 
                      value="{{ old('contact_email', $vendor->contact_email) }}"
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">
                  </div>
                  @error('contact_email')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Phone -->
                <div class="flex flex-col gap-2">
                  <label for="vendorPhone" class="text-sm font-medium text-foreground">Phone Number</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                    <i data-lucide="phone" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="tel" 
                      id="vendorPhone" 
                      name="phone" 
                      placeholder="+62 (812) 3456-7890" 
                      value="{{ old('phone', $vendor->phone) }}"
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">
                  </div>
                  @error('phone')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Tax ID -->
                <div class="flex flex-col gap-2">
                  <label for="taxId" class="text-sm font-medium text-foreground">Tax ID / NPWP</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                    <i data-lucide="file" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="text" 
                      id="taxId" 
                      name="tax_id" 
                      placeholder="Tax ID / NPWP" 
                      value="{{ old('tax_id', $vendor->tax_id) }}"
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">
                  </div>
                  @error('tax_id')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Website -->
                <div class="flex flex-col gap-2">
                  <label for="vendorWebsite" class="text-sm font-medium text-foreground">Website</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-2">
                    <i data-lucide="globe" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="url" 
                      id="vendorWebsite" 
                      name="website" 
                      placeholder="https://example.com" 
                      value="{{ old('website', $vendor->website) }}"
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">
                  </div>
                  @error('website')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>

                <!-- Is Recurring -->
                <div class="flex flex-col gap-2">
                  <label for="isRecurring" class="text-sm font-medium text-foreground">Is Recurring?</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-center gap-3">
                    <i data-lucide="repeat" class="size-5 text-secondary shrink-0"></i>
                    <input 
                      type="checkbox" 
                      id="isRecurring" 
                      name="is_recurring" 
                      value="1"
                      {{ old('is_recurring', $vendor->is_recurring) ? 'checked' : '' }}
                      class="w-4 h-4 cursor-pointer">
                    <span class="text-sm text-foreground">Yes, this is a recurring vendor</span>
                  </div>
                  @error('is_recurring')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            <hr class="border-border">

            <!-- Section 2: Address & Details -->
            <div>
              <h3 class="text-lg font-bold text-foreground mb-4 flex items-center gap-2">
                <i data-lucide="map-pin" class="size-5 text-primary"></i>
                Address & Details
              </h3>
              
              <div class="grid grid-cols-1 gap-6">
                <!-- Address -->
                <div class="flex flex-col gap-2">
                  <label for="vendorAddress" class="text-sm font-medium text-foreground">Address</label>
                  <div class="ring-1 ring-border rounded-2xl px-4 py-3 focus-within:ring-2 focus-within:ring-primary transition-all bg-white flex items-start gap-2">
                    <i data-lucide="map-pin" class="size-5 text-secondary shrink-0 mt-1"></i>
                    <textarea 
                      id="vendorAddress" 
                      name="address" 
                      rows="3"
                      placeholder="Enter vendor address" 
                      class="w-full bg-transparent outline-none font-medium text-foreground placeholder:text-secondary/70">{{ old('address', $vendor->address) }}</textarea>
                  </div>
                  @error('address')
                    <p class="text-xs text-error">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            
            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-border">
              <a href="{{ route('vendors.show', $vendor->id) }}" class="w-full sm:w-auto px-6 py-3.5 ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold transition-all duration-300 cursor-pointer text-center bg-white">
                Cancel
              </a>
              <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-primary text-white rounded-full font-bold hover:bg-primary-hover transition-all duration-300 cursor-pointer flex items-center justify-center gap-2 shadow-lg shadow-primary/20">
                <i data-lucide="save" class="size-5"></i>
                <span>Save Changes</span>
              </button>
            </div>

          </form>
        </div>

      </div>
    </div>

@endsection

@push('scripts')
<script>
  // Handle form errors from server
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editVendorForm');
    
    // Optional: Add client-side validation feedback
    form.addEventListener('submit', function(e) {
      const vendorName = document.getElementById('vendorName').value.trim();
      
      if (!vendorName) {
        e.preventDefault();
        alert('Please enter a vendor name');
        return false;
      }
    });
  });
</script>
@endpush
