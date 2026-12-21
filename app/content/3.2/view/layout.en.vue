<template>
  <h1 class="">Theme Layout</h1>
  <p>
    Seme Framework support theme layout for providing reusable view component.
    The layout contains about HTML general form by loading its required components, such as css loader method, javascript loader, view component, and plain html content.
  </p>

  <h2>Layout Requirements</h2>
  <p>
    Seme Framework only loaded layout with this condition.
  </p>
  <ol>
    <li>
      The layout file location is under <code>page</code> directory inside a theme directory.
    </li>
    <li>
      The layout filename only contain lowercase and dash with .php suffix.
    </li>
    <li>
      Layout file only loaded by <DocLink to="/3.2/controller/loadlayout/">loadLayout method</DocLink> from Controller class.
    </li>
  </ol>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/3.2/view/theme/" class="btn">
        <i class="fa fa-chevron-left"></i>
        theme
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/3.2/view/theme_json/" class="btn">
        theme.json
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Theme Layout',
  description: 'Learn more about theme layout on Seme Framework 3.2.5.'
}
</script>
