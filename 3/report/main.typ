#import "template.typ": *
#import "title.typ": *

#show: project

// Титульник
#title-page(
  institute: "Институт информационных технологий (ИИТ)",
  department: "Кафедра инструментального и прикладного программного обеспечения (ИиППО)",
  discipline: "Проектирование и разработка серверных частей интернет-ресурсов",
  assignment: "Практическая работа №3",
  student: "Ильин Глеб Дмитриевич",
  group: "ИКБО-23-24",
  professor: "Благирев Михаил Михайлович",
  professor-position: "Ассистент",
  date: "11-11-2026"
)

// Оглавление
#outline(title: "Оглавление")
#pagebreak()

#include "content/objective.typ"
#include "content/work.typ"