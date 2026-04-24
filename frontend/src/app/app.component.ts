import { CommonModule } from '@angular/common';
import { HttpClient } from '@angular/common/http';
import { Component, OnInit, inject } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { finalize } from 'rxjs';

type ServiceStatus = 'draft' | 'published' | 'archived';
type BookingStatus = 'pending' | 'accepted' | 'rejected';

interface Service {
  id: number;
  name: string;
  description: string;
  price: number;
  status: ServiceStatus;
}

interface Booking {
  id: number;
  service_id: number;
  customer_name: string;
  customer_email: string;
  notes?: string;
  status: BookingStatus;
  service?: Service;
}

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [CommonModule, FormsModule],
  templateUrl: './app.component.html',
  styleUrl: './app.component.css',
})
export class AppComponent implements OnInit {
  private readonly http = inject(HttpClient);
  private readonly apiUrl = 'http://localhost:8000/api';

  services: Service[] = [];
  bookings: Booking[] = [];

  isServicesLoading = false;
  isBookingsLoading = false;
  isSubmittingBooking = false;

  servicesError = '';
  bookingsError = '';
  submitError = '';
  submitSuccess = '';

  bookingForm = {
    service_id: '',
    customer_name: '',
    customer_email: '',
    notes: '',
  };

  ngOnInit(): void {
    this.fetchServices();
    this.fetchBookings();
  }

  fetchServices(): void {
    this.isServicesLoading = true;
    this.servicesError = '';

    this.http
      .get<{ data: Service[] }>(`${this.apiUrl}/services`)
      .pipe(finalize(() => (this.isServicesLoading = false)))
      .subscribe({
        next: (response) => {
          this.services = response.data;
        },
        error: () => {
          this.servicesError = 'Failed to load services.';
        },
      });
  }

  fetchBookings(): void {
    this.isBookingsLoading = true;
    this.bookingsError = '';

    this.http
      .get<{ data: Booking[] }>(`${this.apiUrl}/booking`)
      .pipe(finalize(() => (this.isBookingsLoading = false)))
      .subscribe({
        next: (response) => {
          this.bookings = response.data;
        },
        error: () => {
          this.bookingsError = 'Failed to load bookings.';
        },
      });
  }

  createBooking(): void {
    this.submitError = '';
    this.submitSuccess = '';
    this.isSubmittingBooking = true;

    this.http
      .post<Booking>(`${this.apiUrl}/booking`, {
        service_id: Number(this.bookingForm.service_id),
        customer_name: this.bookingForm.customer_name,
        customer_email: this.bookingForm.customer_email,
        notes: this.bookingForm.notes || null,
      })
      .pipe(finalize(() => (this.isSubmittingBooking = false)))
      .subscribe({
        next: () => {
          this.submitSuccess = 'Booking request submitted.';
          this.bookingForm = {
            service_id: '',
            customer_name: '',
            customer_email: '',
            notes: '',
          };
          this.fetchBookings();
        },
        error: (error) => {
          this.submitError = error?.error?.message ?? 'Failed to create booking.';
        },
      });
  }

  publishedServices(): Service[] {
    return this.services.filter((service) => service.status === 'published');
  }
}
