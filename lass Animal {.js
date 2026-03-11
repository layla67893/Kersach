class Animal {
  constructor(name, sound) {
    this.name = name;
    this.sound = sound;
  }

  makeSound() {
    console.log(this.name + " издает звук: " + this.sound);
  }
}

// Создание объектов (экземпляров класса)
let dog = new Animal("Собака", "Гав");
let cat = new Animal("Кошка", "Мяу");

// Вызов методов
dog.makeSound();
cat.makeSound();