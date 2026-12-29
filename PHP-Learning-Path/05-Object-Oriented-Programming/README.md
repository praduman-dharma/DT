# 05-Object-Oriented-Programming

## Overview
Learn professional PHP development using Object-Oriented Programming (OOP). This module covers classes, inheritance, and advanced design patterns that enable scalable, maintainable code.

## Learning Path

### 01-OOP-Basics/
Understand OOP fundamentals.

- **01-classes-and-objects.php** — Define and instantiate classes
- **02-this-keyword.php** — Reference object properties
- **03-constructors.php** — Initialize objects with constructors
- **04-destructors.php** — Cleanup with destructors
- **05-getters-and-setters.php** — Set and read properties through methods; instanceof
- **06-constructor-with-properties.php** — Set several properties in the constructor
- **07-destructor-order.php** — See when the destructor runs

### 02-Inheritance/
Extend functionality through inheritance.

- **01-inheritance-basics.php** — Extend parent classes
- **02-multiple-child-classes.php** — Several child classes of one parent
- **03-parent-constructor.php** — Call the parent constructor with parent::__construct()

### 03-Access-Modifiers/
Control visibility of class members.

- **01-public-modifier.php** — Publicly accessible members
- **02-private-modifier.php** — Private members (encapsulation)
- **03-protected-modifier.php** — Protected members (inheritance)
- **04-private-constructor.php** — A private constructor blocks "new" from outside

### 04-Advanced-OOP/
Master advanced OOP concepts.

- **01-static-members.php** — Static properties and methods
- **02-abstract-classes.php** — Abstract classes and methods
- **03-class-constants.php** — Define constants in classes
- **04-interfaces-basics.php** — Define contracts with interfaces
- **05-interfaces-implementation.php** — Implement interfaces
- **06-interfaces-advanced.php** — Multiple interfaces
- **07-interfaces-multiple.php** — Complex interface hierarchies
- **08-interfaces-complete.php** — Complete interface examples
- **09-method-overriding.php** — Override parent methods
- **10-final-classes-methods.php** — Prevent overriding with final
- **11-static-with-inheritance.php** — Use a static property of the parent class

### 05-File-Inclusion/
Organize code across multiple files.

- **01-include-require.php** — Include and require files
- **02-header-file.php** — Common header inclusion
- **03-footer-file.php** — Common footer inclusion
- **04-include-once.php** — Prevent duplicate inclusions

## Key Concepts

- **Classes**: Blueprints for objects
- **Objects**: Instances of classes
- **Properties**: Object data/attributes
- **Methods**: Object functions/behaviors
- **Inheritance**: Extend class functionality
- **Encapsulation**: Hide internal details
- **Polymorphism**: Different implementations of same interface
- **Abstraction**: Define contracts without implementation

## Common Patterns

```php
// Basic class
class Animal {
    public $name;
    
    public function __construct($name) {
        $this->name = $name;
    }
    
    public function speak() {
        return "Sound!";
    }
}

// Inheritance
class Dog extends Animal {
    public function speak() {
        return "Woof!";
    }
}

// Interface
interface Drawable {
    public function draw();
}

// Implementation
class Circle implements Drawable {
    public function draw() {
        return "Drawing circle";
    }
}
```

## Learning Tips

1. ✅ Understand classes before inheritance
2. ✅ Practice access modifiers to control visibility
3. ✅ Use interfaces to define contracts
4. ✅ Apply SOLID principles as you learn
5. ✅ Build small classes and combine them

## SOLID Principles

- **S** — Single Responsibility: One job per class
- **O** — Open/Closed: Open for extension, closed for modification
- **L** — Liskov Substitution: Subtypes must be substitutable
- **I** — Interface Segregation: Specific interfaces over generic ones
- **D** — Dependency Inversion: Depend on abstractions, not concretions

## Practice Exercises

- Create a Person class with properties and methods
- Build an inheritance hierarchy (Vehicle → Car → Sedan)
- Implement interfaces for different shapes
- Create an abstract base class and extend it

## Next Steps

After completing this module, you're ready for:
- **06-File-Handling/** — Work with file I/O
- **09-Database-Integration/** — Create OOP database classes
- **13-Design-Patterns/** — Build complete applications

## Time Estimate
4-5 hours of practical work
