import { ComponentFixture, TestBed } from '@angular/core/testing';
import { MangaDetalles } from './manga-detalles';

describe('MangaDetalles', () => {
  let component: MangaDetalles;
  let fixture: ComponentFixture<MangaDetalles>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [MangaDetalles],
    }).compileComponents();

    fixture = TestBed.createComponent(MangaDetalles);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
