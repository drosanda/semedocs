<template>
  <h1 class="">Where AS Method</h1>
  <p>
    Here is the basic usage <code>where_as</code> method from <code>$db</code> property on <code>SENE_Model</code> class.
  </p>

  <h2>Basic Usage</h2>
  <CodeSnippet src="4.0/model/where_as/1" />

  <p>The <code>where_as</code> method is part of database class builder for filtering data compatible with WHERE Clause on SQL. This method support chained, and has flow from top to bottom while bracket are used. The <b>difference</b> is this method does not automatically escaped</p>


  <h3>Parameters</h3>
  <p>Where AS method has 2 required parameters that is <b>column name</b> and <b>value</b>, another parameters are optional. Here is the completed parameters can be used by where methods</p>

  <h3>$column_name</h3>
  <p>Column name required for filtering data from table. The columname should exist on selected table. This method has unescaped value.</p>
  <h3>$filter_value</h3>
  <p>Value required for matched with data on table. This method has unescaped value.</p>
  <h3>$operator</h3>
  <p>Default value is AND, this parameter useful for filtering data for multiple condition. Available value <b>AND</b> or <b>OR</b>. Value of this parameter is not case sensitive.</p>
  <h3>$relation_operator</h3>
  <p>Value required for matched $column_name with value. Available value:</p>
  <ul>
    <li>=</li>
    <li>&lt;</li>
    <li>&gt;</li>
    <li>&lt;=</li>
    <li>&gt;=</li>
    <li>&lt;&gt;</li>
    <li>like</li>
    <li>like%</li>
    <li>%like</li>
    <li>%like%</li>
    <li>notlike</li>
    <li>notlike%</li>
    <li>%notlike</li>
    <li>%notlike%</li>
  </ul>
  <p>Value of this parameter is not case sensitive.</p>
  <h3>$open_bracket</h3>
  <p>Required for adding bracket for prioritize condition filtering, default value 0. Available value <b>1</b> and <b>0</b>.</p>
  <h3>$close_bracket</h3>
  <p>Required for adding bracket for prioritize condition filtering, default value 0. Available value <b>1</b> and <b>0</b>.</p>

  <h2>Example</h2>
  <p>
    Here is the basic example using <code>where_as</code> method in a model class.
  </p>
  <CodeSnippet src="4.0/model/where_as/2" />
  <h3>Escaping The Value</h3>
  <p>Escaping value is required for string matching. Here is the example</p>
  <CodeSnippet src="4.0/model/where_as/3" />
  <h2>Basic Where Condition</h2>
  <p>For basic usage, Seme Framework has basic where method called <DocLink to="/4.0/model/where/">where method</DocLink>.</p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/update/" class="btn">
        <i class="fa fa-chevron-left"></i>
        update method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/where_in/" class="btn">
        where in method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Where AS method',
  description: 'Learn where_as method from $db property on SENE_Model class for Seme Framework 4'
}
</script>
