import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { BaseChartDirective } from 'ng2-charts';
import { ChartConfiguration, ChartOptions } from 'chart.js';
import { HolidaysService, Holiday } from '../../services/holidays';

@Component({
  selector: 'app-holidays-chart',
  imports: [CommonModule, BaseChartDirective],
  templateUrl: './holidays-chart.html',
  styleUrl: './holidays-chart.scss'
})
export class HolidaysChartComponent implements OnInit {
  currentYear = new Date().getFullYear();
  rawHolidays: Holiday[] = [];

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
        this.barChartData.datasets[0].data = counts;
        
        // Trigger change detection for the chart
        this.barChartData = { ...this.barChartData };
      },
      error: (err) => console.error('Error loading holidays', err)
    });
  }
}
