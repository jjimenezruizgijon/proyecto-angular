import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { BaseChartDirective } from 'ng2-charts';
import { ChartConfiguration, ChartOptions } from 'chart.js';
import { HolidaysService, Holiday } from '../../services/holidays';

import { FormsModule } from '@angular/forms';

@Component({
  selector: 'app-holidays-chart',
  imports: [CommonModule, BaseChartDirective, FormsModule],
  templateUrl: './holidays-chart.html',
  styleUrl: './holidays-chart.scss'
})
export class HolidaysChartComponent implements OnInit {
  currentYear = new Date().getFullYear();
  availableYears = [this.currentYear - 1, this.currentYear, this.currentYear + 1];
  rawHolidays: Holiday[] = [];
  filteredHolidays: Holiday[] = [];
  searchTerm: string = '';

  public barChartData: ChartConfiguration<'bar'>['data'] = {
    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    datasets: [
      { data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0], label: 'Festivos Nacionales y Autonómicos', backgroundColor: '#059669' }
    ]
  };

  public barChartOptions: ChartOptions<'bar'> = {
    responsive: true,
    scales: {
      y: {
        beginAtZero: true,
        ticks: { stepSize: 1 }
      }
    }
  };

  constructor(private holidaysService: HolidaysService) {}

  ngOnInit(): void {
    this.loadHolidays();
  }

  loadHolidays(): void {
    this.holidaysService.getHolidays(this.currentYear, 'ES').subscribe({
      next: (holidays) => {
        const counts = Array(12).fill(0);
        
        holidays.forEach(holiday => {
          // date is "YYYY-MM-DD"
          const monthIndex = parseInt(holiday.date.split('-')[1], 10) - 1;
          counts[monthIndex]++;
        });

        this.rawHolidays = holidays;
        this.filterHolidays(); // This will populate filteredHolidays
        
        this.barChartData.datasets[0].data = counts;
        
        // Trigger change detection for the chart
        this.barChartData = { ...this.barChartData };
      },
      error: (err) => console.error('Error loading holidays', err)
    });
  }

  onYearChange(): void {
    this.searchTerm = ''; // Reset search term when year changes
    this.loadHolidays();
  }

  filterHolidays(): void {
    if (!this.searchTerm.trim()) {
      this.filteredHolidays = [...this.rawHolidays];
    } else {
      const term = this.searchTerm.toLowerCase();
      this.filteredHolidays = this.rawHolidays.filter(holiday => 
        holiday.localName.toLowerCase().includes(term) || 
        holiday.name.toLowerCase().includes(term)
      );
    }

    // Actualizar también la gráfica
    const counts = Array(12).fill(0);
    this.filteredHolidays.forEach(holiday => {
      const monthIndex = parseInt(holiday.date.split('-')[1], 10) - 1;
      counts[monthIndex]++;
    });
    this.barChartData.datasets[0].data = counts;
    this.barChartData = { ...this.barChartData };
  }
}
