import { ComponentFixture, TestBed } from '@angular/core/testing';

import { HolidaysChart } from './holidays-chart';

describe('HolidaysChart', () => {
  let component: HolidaysChart;
  let fixture: ComponentFixture<HolidaysChart>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HolidaysChart],
    }).compileComponents();

    fixture = TestBed.createComponent(HolidaysChart);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
