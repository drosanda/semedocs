<template>
              <h1 class="">Variable for Template in Seme Framework View</h1>
              <p>There is some variables that defined in Seme Framework.</p>
                <ul>
                  <li><code>&#123;&#123;base_url&#125;&#125;</code>, use for replace the base_url in theme.json dan script.json file.</li>
                  <li><code>&#123;&#123;cdn_url&#125;&#125;</code> use for replace the cdn_url in theme.json dan script.json file.</li>
                  <li><code>$__forward</code> forward all defined variables in current view to another view element.</li>
                </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/" class="btn">
              <i class="fa fa-chevron-left"></i>
              View
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/base_url" class="btn">
              base_url
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Variable in Seme Framework View',
  description: 'Learn more about variable in theme.json and script.json.'
}
</script>
