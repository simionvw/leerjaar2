class Student:
  def __init__(self, naam, leeftijd):
    self.naam = naam
    self.leeftijd = leeftijd
  def is_volwassen(self):
    if self.leeftijd > 18:
      return True
    else:
      return False

s1 = Student("Ali", 19)
s2 = Student("Sara", 20)
s3 = Student("Jan", 17)

studenten = [s1, s2, s3]

for student in studenten:
  print(student.naam, student.leeftijd, student.is_volwassen())

count = 0
for student in studenten:
  if student.is_volwassen():
    count += 1

print(count)